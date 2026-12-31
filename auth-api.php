<?php
header('Content-Type: application/json; charset=utf-8');

session_start();
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

$actionValue = $_POST['action'] ?? $_GET['action'] ?? '';
$action = is_string($actionValue) ? trim($actionValue) : '';
$email = strtolower(trim($_POST['email'] ?? ''));

if (!in_array($action, ['login', 'signup', 'logout', 'session'], true)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid authentication action.']);
    exit;
}

if ($action === 'session') {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
        exit;
    }
    echo json_encode([
        'authenticated' => isset($_SESSION['customer_id'], $_SESSION['customer_email']) &&
            empty($_SESSION['admin_authenticated'])
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

if ($action === 'logout') {
    foreach ([
        'customer_id',
        'customer_number',
        'customer_name',
        'customer_email',
        'customer_phone',
        'csrf_token',
        'pending_checkout_token'
    ] as $customerSessionKey) {
        unset($_SESSION[$customerSessionKey]);
    }

    if (!empty($_SESSION['admin_authenticated'])) {
        session_regenerate_id(true);
    } else {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }

    echo json_encode(['success' => true, 'message' => 'Logged out successfully.']);
    exit;
}

require_once 'db.php';

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Enter a valid email address.']);
    exit;
}

if ($action === 'login') {
    $password = $_POST['password'] ?? '';

    $conn->begin_transaction();
    resequenceDisplayNumbers($conn, 'customers');

    $stmt = $conn->prepare(
        "SELECT customer_id, customer_number, full_name, email, phone, password_hash
         FROM customers
         WHERE email = ?
         LIMIT 1"
    );

    if (!$stmt) {
        $conn->rollback();
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Unable to log in.']);
        exit;
    }

    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $customer = $result->fetch_assoc();
    $stmt->close();
    $conn->commit();

    if (
        !$customer ||
        empty($customer['password_hash']) ||
        !password_verify((string)$password, $customer['password_hash'])
    ) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Email or password is incorrect.']);
        exit;
    }

    session_regenerate_id(true);
    foreach ([
        'admin_authenticated',
        'admin_id',
        'admin_email',
        'admin_username',
        'admin_phone',
        'admin_csrf_token'
    ] as $adminSessionKey) {
        unset($_SESSION[$adminSessionKey]);
    }
    $_SESSION['customer_id'] = (string)$customer['customer_id'];
    $_SESSION['customer_number'] = (int)$customer['customer_number'];
    $_SESSION['customer_name'] = $customer['full_name'];
    $_SESSION['customer_email'] = $customer['email'];
    $_SESSION['customer_phone'] = $customer['phone'];
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    echo json_encode([
        'success' => true,
        'customer' => [
            'accountId' => (string)$customer['customer_id'],
            'customerNumber' => (int)$customer['customer_number'],
            'name' => $customer['full_name'],
            'email' => $customer['email'],
            'phone' => $customer['phone']
        ],
        'csrf_token' => $_SESSION['csrf_token']
    ]);
    exit;
}

$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';

$phoneDigits = preg_replace('/[\s()+-]/', '', $phone);
if (strlen($phoneDigits) === 12 && substr($phoneDigits, 0, 2) === '91') {
    $phoneDigits = substr($phoneDigits, 2);
}

if (
    $name === '' ||
    strlen($name) > 100 ||
    strlen($password) < 6 ||
    !hash_equals($password, $confirmPassword) ||
    !preg_match('/^[6-9][0-9]{9}$/', $phoneDigits)
) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Please check your name, phone number, and passwords.'
    ]);
    exit;
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);

$customerIdentifierLockAcquired = false;
$registrationTransactionStarted = false;
$registrationError = null;

try {
    acquireAdvisoryLock($conn, 'spice_crust_customer_id_generation');
    $customerIdentifierLockAcquired = true;

    $conn->begin_transaction();
    $registrationTransactionStarted = true;
    $allocatedCustomerId = generateCustomerIdentifier($conn);

    $stmt = $conn->prepare(
        "INSERT INTO customers (
            customer_id, customer_number, full_name, email, phone, password_hash
         )
         VALUES (?, 0, ?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE
            full_name = VALUES(full_name),
            phone = VALUES(phone),
            password_hash = VALUES(password_hash)"
    );

    if (!$stmt) {
        throw new RuntimeException('Could not prepare customer registration.');
    }

    $stmt->bind_param('sssss', $allocatedCustomerId, $name, $email, $phone, $passwordHash);
    if (!$stmt->execute()) {
        throw new RuntimeException('Could not save the customer account.');
    }
    $stmt->close();

    resequenceDisplayNumbers($conn, 'customers');

    $customerStmt = $conn->prepare(
        "SELECT customer_id, customer_number
         FROM customers
         WHERE email = ?
         LIMIT 1"
    );
    if (!$customerStmt) {
        throw new RuntimeException('Could not retrieve the customer account.');
    }
    $customerStmt->bind_param('s', $email);
    $customerStmt->execute();
    $savedCustomer = $customerStmt->get_result()->fetch_assoc();
    $customerStmt->close();

    if (!$savedCustomer) {
        throw new RuntimeException('The saved customer account could not be found.');
    }

    $conn->commit();
    $registrationTransactionStarted = false;
    $customerId = (string)$savedCustomer['customer_id'];
    $customerNumber = (int)$savedCustomer['customer_number'];
} catch (Throwable $error) {
    if ($registrationTransactionStarted) {
        try {
            $conn->rollback();
        } catch (Throwable $rollbackError) {
            error_log('Customer registration rollback error: ' . $rollbackError->getMessage());
        }
    }
    $registrationError = $error;
} finally {
    if ($customerIdentifierLockAcquired) {
        try {
            releaseAdvisoryLock($conn, 'spice_crust_customer_id_generation');
        } catch (Throwable $releaseError) {
            error_log('Customer ID lock release error: ' . $releaseError->getMessage());
        }
    }
}

if ($registrationError !== null) {
    error_log('Customer registration error: ' . $registrationError->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Unable to create account.']);
    exit;
}

session_regenerate_id(true);
foreach ([
    'admin_authenticated',
    'admin_id',
    'admin_email',
    'admin_username',
    'admin_phone',
    'admin_csrf_token'
] as $adminSessionKey) {
    unset($_SESSION[$adminSessionKey]);
}
$_SESSION['customer_id'] = $customerId;
$_SESSION['customer_number'] = $customerNumber;
$_SESSION['customer_name'] = $name;
$_SESSION['customer_email'] = $email;
$_SESSION['customer_phone'] = $phone;
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

echo json_encode([
    'success' => true,
    'customer' => [
        'accountId' => (string)$customerId,
        'customerNumber' => $customerNumber,
        'name' => $name,
        'email' => $email,
        'phone' => $phone
    ],
    'csrf_token' => $_SESSION['csrf_token']
]);
?>
