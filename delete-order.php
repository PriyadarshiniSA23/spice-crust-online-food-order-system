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
if (!is_string($orderId) || !preg_match('/^ORD-[0-9]{6,}$/', $orderId)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid order ID.']);
    exit;
}

$lockHeld = false;
$transactionStarted = false;
try {
    acquireAdvisoryLock($conn, 'spice_crust_order_id_generation');
    $lockHeld = true;
    $conn->begin_transaction();
    $transactionStarted = true;

    $check = $conn->prepare('SELECT order_id FROM orders WHERE order_id = ? FOR UPDATE');
    $check->bind_param('s', $orderId);
    $check->execute();
    $exists = $check->get_result()->num_rows > 0;
    $check->close();
    if (!$exists) {
        $conn->rollback();
        $transactionStarted = false;
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Order not found.']);
        exit;
    }

    $itemCountStmt = $conn->prepare('SELECT COUNT(*) AS total FROM order_items WHERE order_id = ?');
    $itemCountStmt->bind_param('s', $orderId);
    $itemCountStmt->execute();
    $itemCount = (int)$itemCountStmt->get_result()->fetch_assoc()['total'];
    $itemCountStmt->close();

    $paymentCountStmt = $conn->prepare('SELECT COUNT(*) AS total FROM payments WHERE order_id = ?');
    $paymentCountStmt->bind_param('s', $orderId);
    $paymentCountStmt->execute();
    $paymentCount = (int)$paymentCountStmt->get_result()->fetch_assoc()['total'];
    $paymentCountStmt->close();

    $deleteStmt = $conn->prepare('DELETE FROM orders WHERE order_id = ?');
    $deleteStmt->bind_param('s', $orderId);
    $deleteStmt->execute();
    if ($deleteStmt->affected_rows !== 1) {
        $deleteStmt->close();
        throw new RuntimeException('Order delete did not affect one record.');
    }
    $deleteStmt->close();

    resequenceDisplayNumbers($conn, 'orders');
    $conn->commit();
    $transactionStarted = false;

    echo json_encode([
        'success' => true,
        'message' => "Order deleted; {$itemCount} item row(s) and {$paymentCount} payment record(s) were removed by the configured foreign-key cascades."
    ]);
} catch (Throwable $error) {
    if ($transactionStarted) {
        $conn->rollback();
    }
    error_log('Order delete error: ' . $error->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Could not delete the order.']);
} finally {
    if ($lockHeld) {
        try {
            releaseAdvisoryLock($conn, 'spice_crust_order_id_generation');
        } catch (Throwable $error) {
            error_log('Order delete lock release error: ' . $error->getMessage());
        }
    }
}
