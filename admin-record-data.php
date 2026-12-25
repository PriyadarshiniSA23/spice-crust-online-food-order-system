<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'admin-session.php';
requireAdminSession();
require_once 'db.php';

$module = $_GET['module'] ?? '';
$id = $_GET['id'] ?? '';

if (!is_string($module) || !is_string($id)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid record request.']);
    exit;
}

function recordNotFound(): void
{
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Record not found.']);
    exit;
}

try {
    if ($module === 'menu') {
        $recordId = filter_var($id, FILTER_VALIDATE_INT);
        if ($recordId === false || $recordId < 1) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid menu item ID.']);
            exit;
        }
        $stmt = $conn->prepare(
            'SELECT item_id, item_name, description, category, price, image,
                    is_available, created_at
             FROM menu_items WHERE item_id = ?'
        );
        $stmt->bind_param('i', $recordId);
        $stmt->execute();
        $record = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$record) {
            recordNotFound();
        }
        echo json_encode(['success' => true, 'record' => $record]);
        exit;
    }

    if ($module === 'customers') {
        if (!preg_match('/^CUS-[0-9]{5,}$/', $id)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid customer ID.']);
            exit;
        }
        $stmt = $conn->prepare(
            'SELECT c.customer_number, c.customer_id, c.full_name, c.email,
                    c.phone, c.created_at,
                    (SELECT o.delivery_address
                     FROM orders o
                     WHERE o.customer_id = c.customer_id
                     ORDER BY o.created_at DESC, o.order_id DESC
                     LIMIT 1) AS address
             FROM customers c WHERE c.customer_id = ?'
        );
        $stmt->bind_param('s', $id);
        $stmt->execute();
        $record = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$record) {
            recordNotFound();
        }
        echo json_encode(['success' => true, 'record' => $record]);
        exit;
    }

    if ($module === 'orders') {
        if (!preg_match('/^ORD-[0-9]{6,}$/', $id)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid order ID.']);
            exit;
        }
        $stmt = $conn->prepare(
            'SELECT order_number, order_id, customer_id, customer_name,
                    customer_email, customer_phone, delivery_address, subtotal,
                    delivery_fee, gst_amount, platform_fee, grand_total,
                    order_status, created_at
             FROM orders WHERE order_id = ?'
        );
        $stmt->bind_param('s', $id);
        $stmt->execute();
        $record = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$record) {
            recordNotFound();
        }

        $itemsStmt = $conn->prepare(
            'SELECT order_item_id, item_id, item_name, unit_price, quantity, line_total
             FROM order_items WHERE order_id = ? ORDER BY order_item_id ASC'
        );
        $itemsStmt->bind_param('s', $id);
        $itemsStmt->execute();
        $itemsResult = $itemsStmt->get_result();
        $record['items'] = [];
        while ($item = $itemsResult->fetch_assoc()) {
            $record['items'][] = $item;
        }
        $itemsStmt->close();

        $paymentsStmt = $conn->prepare(
            'SELECT payment_id, payment_method, payment_amount, payment_status,
                    transaction_id, payment_reference, created_at, paid_at
             FROM payments WHERE order_id = ? ORDER BY payment_id DESC'
        );
        $paymentsStmt->bind_param('s', $id);
        $paymentsStmt->execute();
        $paymentsResult = $paymentsStmt->get_result();
        $record['payments'] = [];
        while ($payment = $paymentsResult->fetch_assoc()) {
            $record['payments'][] = $payment;
        }
        $paymentsStmt->close();

        echo json_encode(['success' => true, 'record' => $record]);
        exit;
    }

    if ($module === 'order-items') {
        $recordId = filter_var($id, FILTER_VALIDATE_INT);
        if ($recordId === false || $recordId < 1) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid order item ID.']);
            exit;
        }
        $stmt = $conn->prepare(
            'SELECT oi.order_item_id, oi.order_id, o.order_number,
                    o.customer_id, o.customer_name, o.customer_email,
                    o.customer_phone, o.delivery_address, o.order_status,
                    oi.item_id, oi.item_name, oi.unit_price,
                    oi.quantity, oi.line_total
             FROM order_items oi
             JOIN orders o ON o.order_id = oi.order_id
             WHERE oi.order_item_id = ?'
        );
        $stmt->bind_param('i', $recordId);
        $stmt->execute();
        $record = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$record) {
            recordNotFound();
        }
        echo json_encode(['success' => true, 'record' => $record]);
        exit;
    }

    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid record type.']);
} catch (Throwable $error) {
    error_log('Admin record query error: ' . $error->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Could not load record details.']);
}
