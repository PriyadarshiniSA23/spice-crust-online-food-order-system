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

$customerId = $_POST['customer_id'] ?? '';
if (!is_string($customerId) || !preg_match('/^CUS-[0-9]{5,}$/', $customerId)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid customer ID.']);
    exit;
}

$lockHeld = false;
$transactionStarted = false;
try {
    acquireAdvisoryLock($conn, 'spice_crust_customer_id_generation');
    $lockHeld = true;
    $conn->begin_transaction();
    $transactionStarted = true;

    $check = $conn->prepare('SELECT customer_id FROM customers WHERE customer_id = ? FOR UPDATE');
    $check->bind_param('s', $customerId);
    $check->execute();
    $exists = $check->get_result()->num_rows > 0;
    $check->close();
    if (!$exists) {
        $conn->rollback();
        $transactionStarted = false;
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Customer not found.']);
        exit;
    }

    $stmt = $conn->prepare('DELETE FROM customers WHERE customer_id = ?');
    $stmt->bind_param('s', $customerId);
    $stmt->execute();
    if ($stmt->affected_rows !== 1) {
        $stmt->close();
        throw new RuntimeException('Customer delete did not affect one record.');
    }
    $stmt->close();

    resequenceDisplayNumbers($conn, 'customers');
    $conn->commit();
    $transactionStarted = false;

    echo json_encode([
        'success' => true,
        'message' => 'Customer deleted. Existing orders were retained and detached from this customer.'
    ]);
} catch (Throwable $error) {
    if ($transactionStarted) {
        $conn->rollback();
    }
    error_log('Customer delete error: ' . $error->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Could not delete the customer.']);
} finally {
    if ($lockHeld) {
        try {
            releaseAdvisoryLock($conn, 'spice_crust_customer_id_generation');
        } catch (Throwable $error) {
            error_log('Customer delete lock release error: ' . $error->getMessage());
        }
    }
}
