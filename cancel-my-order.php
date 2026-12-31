<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

session_start();

function cancellationError(int $statusCode, string $message): void
{
    http_response_code($statusCode);
    echo json_encode(['success' => false, 'message' => $message]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    cancellationError(405, 'Invalid request method.');
}

if (
    !isset($_SESSION['customer_id'], $_SESSION['customer_email']) ||
    !empty($_SESSION['admin_authenticated'])
) {
    cancellationError(401, 'Please log in again.');
}

$submittedToken = $_POST['csrf_token'] ?? '';
if (
    !is_string($submittedToken) ||
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $submittedToken)
) {
    cancellationError(403, 'Your session expired. Please log in again.');
}

require_once 'db.php';

$orderIdValue = $_POST['order_id'] ?? '';
$orderId = is_string($orderIdValue) ? trim($orderIdValue) : '';
if (!preg_match('/^ORD-[0-9]{6,}$/', $orderId)) {
    cancellationError(400, 'Invalid order ID.');
}

try {
    if (!$conn->begin_transaction()) {
        throw new RuntimeException('Could not start order cancellation transaction.');
    }

    $orderStmt = $conn->prepare(
        'SELECT customer_id, customer_email, order_status
         FROM orders
         WHERE order_id = ?
         FOR UPDATE'
    );
    if (!$orderStmt) {
        throw new RuntimeException('Could not prepare order cancellation lookup.');
    }
    $orderStmt->bind_param('s', $orderId);
    if (!$orderStmt->execute()) {
        throw new RuntimeException('Could not retrieve order for cancellation.');
    }
    $order = $orderStmt->get_result()->fetch_assoc();
    $orderStmt->close();

    if (
        !$order ||
        $order['customer_id'] !== (string)$_SESSION['customer_id'] ||
        strcasecmp($order['customer_email'], (string)$_SESSION['customer_email']) !== 0
    ) {
        $conn->rollback();
        cancellationError(404, 'Order not found.');
    }

    if (!in_array($order['order_status'], ['Pending Payment', 'Confirmed'], true)) {
        $conn->rollback();
        cancellationError(409, 'This order can no longer be cancelled.');
    }

    $cancelledStatus = 'Cancelled';
    $updateStmt = $conn->prepare(
        "UPDATE orders
         SET order_status = ?
         WHERE order_id = ? AND order_status IN ('Pending Payment', 'Confirmed')"
    );
    if (!$updateStmt) {
        throw new RuntimeException('Could not prepare order cancellation update.');
    }
    $updateStmt->bind_param('ss', $cancelledStatus, $orderId);
    if (!$updateStmt->execute()) {
        throw new RuntimeException('Could not update order status.');
    }
    $updated = $updateStmt->affected_rows === 1;
    $updateStmt->close();

    if (!$updated) {
        $conn->rollback();
        cancellationError(409, 'This order can no longer be cancelled.');
    }

    if (!$conn->commit()) {
        throw new RuntimeException('Could not commit order cancellation.');
    }

    echo json_encode([
        'success' => true,
        'order_id' => $orderId,
        'order_status' => $cancelledStatus
    ]);
} catch (Throwable $error) {
    try {
        $conn->rollback();
    } catch (Throwable $rollbackError) {
        error_log('Order cancellation rollback error: ' . $rollbackError->getMessage());
    }
    error_log('Customer order cancellation error: ' . $error->getMessage());
    cancellationError(500, 'Unable to cancel this order. Please try again.');
}

$conn->close();
?>
