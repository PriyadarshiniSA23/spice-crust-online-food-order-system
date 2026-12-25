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
$name = $_POST['full_name'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
if (!is_string($name) || !is_string($email) || !is_string($phone)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Enter valid customer details.']);
    exit;
}
$name = trim($name);
$email = strtolower(trim($email));
$phone = trim($phone);
$phoneDigits = preg_replace('/[\s()+-]/', '', $phone);
if (strlen((string)$phoneDigits) === 12 && substr((string)$phoneDigits, 0, 2) === '91') {
    $phoneDigits = substr((string)$phoneDigits, 2);
}

if (
    !is_string($customerId) ||
    !preg_match('/^CUS-[0-9]{5,}$/', $customerId) ||
    $name === '' ||
    strlen($name) > 100 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($email) > 150 ||
    strlen($phone) > 15 ||
    !preg_match('/^[6-9][0-9]{9}$/', (string)$phoneDigits)
) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Enter valid customer details.']);
    exit;
}

try {
    $stmt = $conn->prepare(
        'UPDATE customers SET full_name = ?, email = ?, phone = ? WHERE customer_id = ?'
    );
    if (!$stmt) {
        throw new RuntimeException('Could not prepare customer update.');
    }

    $stmt->bind_param('ssss', $name, $email, $phone, $customerId);
    $stmt->execute();
    $affectedRows = $stmt->affected_rows;
    $errorCode = $stmt->errno;
    $stmt->close();

    if ($errorCode === 1062) {
        http_response_code(409);
        echo json_encode(['success' => false, 'message' => 'That email is already in use.']);
        exit;
    }

    if ($affectedRows === 0) {
        $check = $conn->prepare('SELECT customer_id FROM customers WHERE customer_id = ?');
        $check->bind_param('s', $customerId);
        $check->execute();
        $exists = $check->get_result()->num_rows > 0;
        $check->close();
        if (!$exists) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Customer not found.']);
            exit;
        }
    }

    echo json_encode(['success' => true, 'message' => 'Customer updated successfully.']);
} catch (Throwable $error) {
    if ($error instanceof mysqli_sql_exception && (int)$error->getCode() === 1062) {
        http_response_code(409);
        echo json_encode(['success' => false, 'message' => 'That email is already in use.']);
        exit;
    }
    error_log('Customer update error: ' . $error->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Could not update the customer.']);
}
