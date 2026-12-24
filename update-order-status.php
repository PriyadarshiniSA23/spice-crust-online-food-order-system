
<?php
header('Content-Type: application/json; charset=utf-8');

require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method.'
    ]);
    exit;
}

$orderId = filter_input(INPUT_POST, 'order_id', FILTER_VALIDATE_INT);
$status = trim($_POST['status'] ?? '');

$allowedStatuses = ['Pending', 'Preparing', 'Delivered', 'Cancelled'];

if (!$orderId || !in_array($status, $allowedStatuses, true)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Invalid order ID or status.'
    ]);
    exit;
}

try {
    $stmt = $conn->prepare(
        "UPDATE orders SET order_status = ? WHERE order_id = ?"
    );

    $stmt->bind_param("si", $status, $orderId);
    $stmt->execute();

    if ($stmt->affected_rows === 0) {
        $check = $conn->prepare(
            "SELECT order_id FROM orders WHERE order_id = ?"
        );

        $check->bind_param("i", $orderId);
        $check->execute();

        $exists = $check->get_result()->num_rows > 0;
        $check->close();

        if (!$exists) {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'message' => 'Order not found.'
            ]);
            exit;
        }
    }

    $stmt->close();

    echo json_encode([
        'success' => true,
        'message' => 'Order status updated successfully.'
    ]);

} catch (Throwable $error) {
    error_log('Order status update error: ' . $error->getMessage());

    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Could not update order status.'
    ]);
}
?>
