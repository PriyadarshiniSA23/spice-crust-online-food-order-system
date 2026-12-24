
<?php
require_once 'db.php';

header('Content-Type: application/json');

function sendResponse($success, $message, $status = 200) {
    http_response_code($status);
    echo json_encode([
        'success' => $success,
        'message' => $message
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(false, 'Invalid request method.', 405);
}

$itemId = (int)($_POST['item_id'] ?? 0);
$name = trim($_POST['name'] ?? '');
$category = trim($_POST['category'] ?? '');
$price = (float)($_POST['price'] ?? 0);
$available = isset($_POST['available']) && $_POST['available'] === '1' ? 1 : 0;

if ($name === '' || $category === '' || $price <= 0) {
    sendResponse(false, 'Please enter valid menu item details.', 400);
}

// Preserve the existing image when editing without selecting a new one.
$image = trim($_POST['image'] ?? '');

if ($itemId > 0 && $image === '') {
    $oldStmt = $conn->prepare(
        "SELECT image FROM menu_items WHERE item_id = ?"
    );

    $oldStmt->bind_param("i", $itemId);
    $oldStmt->execute();
    $oldResult = $oldStmt->get_result();

    if ($oldRow = $oldResult->fetch_assoc()) {
        $image = $oldRow['image'] ?? '';
    } else {
        $oldStmt->close();
        sendResponse(false, 'Menu item not found.', 404);
    }

    $oldStmt->close();
}

// Handle a newly uploaded image.
if (isset($_FILES['image_file']) &&
    $_FILES['image_file']['error'] !== UPLOAD_ERR_NO_FILE) {

    if ($_FILES['image_file']['error'] !== UPLOAD_ERR_OK) {
        sendResponse(false, 'Image upload failed. Please try again.', 400);
    }

    $maxSize = 5 * 1024 * 1024;

    if ($_FILES['image_file']['size'] > $maxSize) {
        sendResponse(false, 'Image size must be below 5 MB.', 400);
    }

    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    $fileInfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $fileInfo->file($_FILES['image_file']['tmp_name']);

    if (!isset($allowedTypes[$mimeType])) {
        sendResponse(false, 'Only JPG, PNG, and WEBP images are allowed.', 400);
    }

    $uploadDirectory = __DIR__ . '/uploads/';

    if (!is_dir($uploadDirectory) ||
        !is_writable($uploadDirectory)) {
        sendResponse(false, 'The uploads folder is not writable.', 500);
    }

    $extension = $allowedTypes[$mimeType];
    $fileName = 'food_' . bin2hex(random_bytes(12)) . '.' . $extension;

    if (!move_uploaded_file(
        $_FILES['image_file']['tmp_name'],
        $uploadDirectory . $fileName
    )) {
        sendResponse(false, 'Could not save the uploaded image.', 500);
    }

    $image = 'uploads/' . $fileName;
}

// Update an existing menu item.
if ($itemId > 0) {

    $stmt = $conn->prepare(
        "UPDATE menu_items
         SET item_name = ?, category = ?, price = ?,
             image = ?, is_available = ?
         WHERE item_id = ?"
    );

    $stmt->bind_param(
        "ssdsii",
        $name,
        $category,
        $price,
        $image,
        $available,
        $itemId
    );

} else {

    // Insert a new menu item.
    $stmt = $conn->prepare(
        "INSERT INTO menu_items
         (item_name, category, price, image, is_available)
         VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "ssdsi",
        $name,
        $category,
        $price,
        $image,
        $available
    );
}

if ($stmt->execute()) {
    $stmt->close();
    sendResponse(true, 'Menu item saved successfully.');
}

$error = $stmt->error;
$stmt->close();

if ($conn->errno === 1062) {
    sendResponse(false, 'A menu item with this name already exists.', 409);
}

sendResponse(false, 'Database error: ' . $error, 500);
?>
