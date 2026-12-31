<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'auth.php';
requireAdminCsrf();
require_once 'db.php';

function menuResponse(bool $success, string $message, int $status = 200): void
{
    http_response_code($status);
    echo json_encode(['success' => $success, 'message' => $message]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    menuResponse(false, 'Invalid request method.', 405);
}

$itemIdRaw = $_POST['item_id'] ?? '';
$name = $_POST['name'] ?? '';
$description = $_POST['description'] ?? '';
$category = $_POST['category'] ?? '';
$priceRaw = $_POST['price'] ?? '';
$availability = $_POST['available'] ?? '';
$foodType = $_POST['food_type'] ?? '';
$durationRaw = $_POST['duration'] ?? '';

if (
    !is_string($itemIdRaw) ||
    !is_string($name) ||
    !is_string($description) ||
    !is_string($category) ||
    !is_string($priceRaw) ||
    !is_string($availability) ||
    !is_string($foodType) ||
    !is_string($durationRaw)
) {
    menuResponse(false, 'Invalid menu item data.', 400);
}

$itemIdRaw = trim($itemIdRaw);
$itemId = $itemIdRaw === '' ? '' : $itemIdRaw;
$isUpdate = $itemId !== '';
$name = trim($name);
$description = trim($description);
$category = trim($category);
$price = filter_var($priceRaw, FILTER_VALIDATE_FLOAT);
$foodType = trim($foodType);
$durationRaw = trim($durationRaw);
$durationDigits = ltrim($durationRaw, '0');
$duration = $durationRaw === ''
    ? null
    : filter_var($durationDigits === '' ? '0' : $durationDigits, FILTER_VALIDATE_INT);

if (
    ($itemId !== '' && !preg_match('/^ITEM-[0-9]{3,}$/', $itemId)) ||
    $name === '' ||
    strlen($name) > 150 ||
    strlen($description) > 2000 ||
    $category === '' ||
    strlen($category) > 100 ||
    $price === false ||
    !is_finite((float)$price) ||
    $price <= 0 ||
    $price > 99999999.99 ||
    !in_array($availability, ['0', '1'], true) ||
    !in_array($foodType, ['', 'Veg', 'Non-Veg'], true) ||
    ($durationRaw !== '' && (
        !preg_match('/^[0-9]+$/', $durationRaw) ||
        $duration === false ||
        $duration < 1 ||
        $duration > 4294967295
    ))
) {
    menuResponse(false, 'Please enter valid menu item details.', 400);
}

$descriptionValue = $description === '' ? null : $description;
$foodTypeValue = $foodType === '' ? null : $foodType;
$durationValue = $durationRaw === '' ? null : $durationRaw;
$imagePath = null;
$uploadedPath = null;

try {
    if ($itemId !== '') {
        $existingStmt = $conn->prepare('SELECT item_id FROM menu_items WHERE item_id = ?');
        $existingStmt->bind_param('s', $itemId);
        $existingStmt->execute();
        $existing = $existingStmt->get_result()->fetch_assoc();
        $existingStmt->close();
        if (!$existing) {
            menuResponse(false, 'Menu item not found.', 404);
        }
    }

    if (isset($_FILES['image_file']) &&
    $_FILES['image_file']['error'] !== UPLOAD_ERR_NO_FILE) {

    if ($_FILES['image_file']['error'] !== UPLOAD_ERR_OK) {
        menuResponse(false, 'Image upload failed. Please try again.', 400);
    }

    // Allow files strictly below 2 MB.
    if ($_FILES['image_file']['size'] >= 2 * 1024 * 1024) {
        menuResponse(false, 'Image size must be less than 2 MB.', 400);
    }

    // Allow only JPG/JPEG and PNG images.
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png'
    ];

    // Verify actual file MIME type.
    $fileInfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $fileInfo->file($_FILES['image_file']['tmp_name']);

    if (!isset($allowedTypes[$mimeType])) {
        menuResponse(false, 'Only JPG, JPEG, and PNG images are allowed.', 400);
    }

    $uploadDirectory = __DIR__ . '/uploads/';

    if (!is_dir($uploadDirectory) || !is_writable($uploadDirectory)) {
        menuResponse(false, 'The uploads folder is not writable.', 500);
    }

    $fileName = 'food_' . bin2hex(random_bytes(12)) . '.' . $allowedTypes[$mimeType];
    $uploadedPath = $uploadDirectory . $fileName;

    if (!move_uploaded_file($_FILES['image_file']['tmp_name'], $uploadedPath)) {
        menuResponse(false, 'Could not save the uploaded image.', 500);
    }

    $imagePath = 'uploads/' . $fileName;
}
    if ($itemId !== '') {
        if ($uploadedPath !== null) {
            $stmt = $conn->prepare(
                'UPDATE menu_items
                 SET item_name = ?, description = ?, category = ?, price = ?,
                     image = ?, is_available = ?, food_type = ?, duration = ?
                 WHERE item_id = ?'
            );
            $stmt->bind_param(
                'sssdsisss',
                $name,
                $descriptionValue,
                $category,
                $price,
                $imagePath,
                $availability,
                $foodTypeValue,
                $durationValue,
                $itemId
            );
        } else {
            $stmt = $conn->prepare(
                'UPDATE menu_items
                 SET item_name = ?, description = ?, category = ?, price = ?,
                     is_available = ?, food_type = ?, duration = ?
                 WHERE item_id = ?'
            );
            $stmt->bind_param(
                'sssdisss',
                $name,
                $descriptionValue,
                $category,
                $price,
                $availability,
                $foodTypeValue,
                $durationValue,
                $itemId
            );
        }
    } else {
        acquireAdvisoryLock($conn, 'spice_crust_menu_id_generation');
        $itemId = generateMenuIdentifier($conn);
        $stmt = $conn->prepare(
            'INSERT INTO menu_items
             (item_id, item_name, description, category, price, image, is_available,
              food_type, duration)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->bind_param(
            'ssssdsiss',
            $itemId,
            $name,
            $descriptionValue,
            $category,
            $price,
            $imagePath,
            $availability,
            $foodTypeValue,
            $durationValue
        );
    }

    if (!$stmt->execute()) {
        $errorCode = $stmt->errno;
        $stmt->close();
        if ($uploadedPath !== null && is_file($uploadedPath)) {
            unlink($uploadedPath);
        }
        if ($errorCode === 1062) {
            menuResponse(false, 'A menu item with this name already exists.', 409);
        }
        menuResponse(false, 'Could not save the menu item.', 500);
    }

    $stmt->close();
    if (!$isUpdate) {
        releaseAdvisoryLock($conn, 'spice_crust_menu_id_generation');
    }
    menuResponse(
        true,
        $isUpdate ? 'Menu item updated successfully.' : 'Menu item added successfully.'
    );
} catch (Throwable $error) {
    if ($uploadedPath !== null && is_file($uploadedPath)) {
        unlink($uploadedPath);
    }
    if ($error instanceof mysqli_sql_exception && (int)$error->getCode() === 1062) {
        menuResponse(false, 'A menu item with this name already exists.', 409);
    }
    error_log('Menu save error: ' . $error->getMessage());
    menuResponse(false, 'Could not save the menu item.', 500);
}
