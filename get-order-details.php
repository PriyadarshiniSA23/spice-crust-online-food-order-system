<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

session_start();

function orderDetailsError(int $statusCode, string $message): void
{
    http_response_code($statusCode);
    echo json_encode(['success' => false, 'message' => $message]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    orderDetailsError(405, 'Invalid request method.');
}

if (
    !isset($_SESSION['customer_id'], $_SESSION['customer_email']) ||
    !empty($_SESSION['admin_authenticated'])
) {
    orderDetailsError(401, 'Please log in again.');
}

require_once 'db.php';

$orderIdValue = $_GET['order_id'] ?? '';
$orderId = is_string($orderIdValue) ? trim($orderIdValue) : '';
if (!preg_match('/^ORD-[0-9]{6,}$/', $orderId)) {
    orderDetailsError(400, 'Invalid order ID.');
}

try {
    $orderStmt = $conn->prepare(
        'SELECT order_id, customer_id, customer_name, customer_email, customer_phone,
                delivery_address, subtotal, delivery_fee, gst_amount, platform_fee,
                grand_total, order_status, created_at
         FROM orders
         WHERE order_id = ?
         LIMIT 1'
    );
    if (!$orderStmt) {
        throw new RuntimeException('Could not prepare order details lookup.');
    }

    $orderStmt->bind_param('s', $orderId);
    if (!$orderStmt->execute()) {
        throw new RuntimeException('Could not retrieve order details.');
    }
    $order = $orderStmt->get_result()->fetch_assoc();
    $orderStmt->close();

    if (
        !$order ||
        $order['customer_id'] !== (string)$_SESSION['customer_id'] ||
        strcasecmp($order['customer_email'], (string)$_SESSION['customer_email']) !== 0
    ) {
        orderDetailsError(404, 'Order not found.');
    }

    $itemsStmt = $conn->prepare(
        'SELECT oi.order_item_id, oi.item_name, oi.unit_price, oi.quantity,
                oi.line_total, mi.image
         FROM order_items oi
         LEFT JOIN menu_items mi ON mi.item_id = oi.item_id
         WHERE oi.order_id = ?
         ORDER BY oi.order_item_id ASC'
    );
    if (!$itemsStmt) {
        throw new RuntimeException('Could not prepare order items lookup.');
    }
    $itemsStmt->bind_param('s', $orderId);
    if (!$itemsStmt->execute()) {
        throw new RuntimeException('Could not retrieve order items.');
    }
    $itemsResult = $itemsStmt->get_result();
    $order['items'] = [];
    while ($item = $itemsResult->fetch_assoc()) {
        $order['items'][] = $item;
    }
    $itemsStmt->close();

    $paymentsStmt = $conn->prepare(
        'SELECT payment_method, payment_amount, payment_status,
                COALESCE(payment_reference, transaction_id) AS payment_reference,
                paid_at
         FROM payments
         WHERE order_id = ?
         ORDER BY payment_id DESC'
    );
    if (!$paymentsStmt) {
        throw new RuntimeException('Could not prepare payment information lookup.');
    }
    $paymentsStmt->bind_param('s', $orderId);
    if (!$paymentsStmt->execute()) {
        throw new RuntimeException('Could not retrieve payment information.');
    }
    $paymentsResult = $paymentsStmt->get_result();
    $order['payments'] = [];
    while ($payment = $paymentsResult->fetch_assoc()) {
        $order['payments'][] = $payment;
    }
    $paymentsStmt->close();

    echo json_encode(['success' => true, 'order' => $order]);
} catch (Throwable $error) {
    error_log('Customer order details error: ' . $error->getMessage());
    orderDetailsError(500, 'Unable to retrieve order details.');
}

$conn->close();
?>
