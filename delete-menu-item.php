
<?php
header('Content-Type: application/json; charset=utf-8');

require_once 'admin-session.php';
requireAdminSession();
requireAdminCsrf();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);

    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method.'
    ]);
    exit;
}

$itemId = $_POST['item_id'] ?? '';
$itemId = is_string($itemId) ? trim($itemId) : '';

if (!preg_match('/^ITEM-[0-9]{3,}$/', $itemId)) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Invalid food item ID.'
    ]);
    exit;
}

try {
    $conn->begin_transaction();

    $check = $conn->prepare(
        "SELECT item_id FROM menu_items WHERE item_id = ? FOR UPDATE"
    );

    $check->bind_param("s", $itemId);
    $check->execute();

    $exists = $check->get_result()->num_rows > 0;
    $check->close();

    if (!$exists) {
        $conn->rollback();

        http_response_code(404);

        echo json_encode([
            'success' => false,
            'message' => 'Food item not found.'
        ]);
        exit;
    }

    $orderCheck = $conn->prepare(
        "SELECT COUNT(*) AS total
         FROM order_items
         WHERE item_id = ?"
    );

    $orderCheck->bind_param("s", $itemId);
    $orderCheck->execute();

    $orderCount = (int)$orderCheck->get_result()->fetch_assoc()['total'];
    $orderCheck->close();

    if ($orderCount > 0) {
        $stmt = $conn->prepare(
            "UPDATE menu_items SET is_available = 0 WHERE item_id = ?"
        );

        $stmt->bind_param("s", $itemId);
        $stmt->execute();
        $stmt->close();

        $message = 'This food item has previous orders, so it was marked unavailable instead of being permanently deleted.';

    } else {
        $stmt = $conn->prepare(
            "DELETE FROM menu_items WHERE item_id = ?"
        );

        $stmt->bind_param("s", $itemId);
        $stmt->execute();
        $stmt->close();

        $message = 'Food item deleted successfully.';
    }

    $conn->commit();

    echo json_encode([
        'success' => true,
        'message' => $message
    ]);

} catch (Throwable $error) {
    $conn->rollback();

    error_log('Menu delete error: ' . $error->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Could not delete the food item.'
    ]);
}
?>
