<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'admin-session.php';
requireAdminSession();
requireAdminCsrf();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

$orderId = $_POST['order_id'] ?? '';
$name = $_POST['customer_name'] ?? '';
$phone = $_POST['customer_phone'] ?? '';
$address = $_POST['delivery_address'] ?? '';
$status = $_POST['order_status'] ?? '';
if (
    !is_string($name) ||
    !is_string($phone) ||
    !is_string($address) ||
    !is_string($status)
) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Enter valid order details.']);
    exit;
}
$name = trim($name);
$phone = trim($phone);
$address = trim($address);
$phoneDigits = preg_replace('/[\s()+-]/', '', $phone);
if (strlen((string)$phoneDigits) === 12 && substr((string)$phoneDigits, 0, 2) === '91') {
    $phoneDigits = substr((string)$phoneDigits, 2);
}
$allowedStatuses = ['Pending', 'Confirmed', 'Preparing', 'Delivered', 'Cancelled'];

if (
    !is_string($orderId) ||
    !preg_match('/^ORD-[0-9]{6,}$/', $orderId) ||
    $name === '' ||
    strlen($name) > 100 ||
    strlen($phone) > 15 ||
    !preg_match('/^[6-9][0-9]{9}$/', (string)$phoneDigits) ||
    $address === '' ||
    strlen($address) > 500 ||
    !is_string($status) ||
    !in_array($status, $allowedStatuses, true)
) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Enter valid order details.']);
    exit;
}

try {
    $stmt = $conn->prepare(
        'UPDATE orders
         SET customer_name = ?, customer_phone = ?, delivery_address = ?, order_status = ?
         WHERE order_id = ?'
    );
    $stmt->bind_param('sssss', $name, $phone, $address, $status, $orderId);
    $stmt->execute();
    $affectedRows = $stmt->affected_rows;
    $stmt->close();

    if ($affectedRows === 0) {
        $check = $conn->prepare('SELECT order_id FROM orders WHERE order_id = ?');
        $check->bind_param('s', $orderId);
        $check->execute();
        $exists = $check->get_result()->num_rows > 0;
        $check->close();
        if (!$exists) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Order not found.']);
            exit;
        }
    }

    echo json_encode([
        'success' => true,
        'message' => 'Order details updated. Customer IDs, payment data and totals were not changed.'
    ]);
} catch (Throwable $error) {
    error_log('Order update error: ' . $error->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Could not update the order.']);
}
