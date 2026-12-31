<?php
header('Content-Type: application/json; charset=utf-8');
session_start();
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

$action = $_POST['action'] ?? '';
if (!is_string($action)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid admin action.']);
    exit;
}

if ($action === 'login') {
    require_once 'db.php';

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $username = is_string($username) ? trim($username) : '';
    $password = is_string($password) ? $password : '';

    $stmt = $conn->prepare(
        "SELECT admin_id, username, full_name, email, password_hash, phone
         FROM admins WHERE username = ? OR email = ? LIMIT 1"
    );
    $stmt->bind_param('ss', $username, $username);
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$admin || !password_verify($password, $admin['password_hash'])) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'The username or password is incorrect.']);
        exit;
    }

    session_regenerate_id(true);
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
    $_SESSION['admin_authenticated'] = true;
    $_SESSION['admin_id'] = $admin['admin_id'];
    $_SESSION['admin_email'] = $admin['email'];
    $_SESSION['admin_username'] = $admin['full_name'];
    $_SESSION['admin_phone'] = $admin['phone'];
    $_SESSION['admin_csrf_token'] = bin2hex(random_bytes(32));

    echo json_encode([
        'success' => true,
        'admin' => [
            'adminId' => 'spiceCrustAdmin',
            'username' => $_SESSION['admin_username'],
            'email' => $_SESSION['admin_email'],
            'phone' => $_SESSION['admin_phone']
        ]
    ]);
    exit;
}

require_once 'admin-session.php';
requireAdminSession();
requireAdminCsrf();
require_once 'db.php';

if ($action === 'profile') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $phone = trim($_POST['phone'] ?? '');
    $newPassword = $_POST['new_password'] ?? '';
    $newPasswordConfirm = $_POST['new_password_confirm'] ?? '';

    if (
        !is_string($fullName) ||
        strlen($fullName) < 1 ||
        strlen($fullName) > 100 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 150 ||
        !is_string($phone) ||
        strlen($phone) > 15
    ) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Please enter valid profile details.']);
        exit;
    }

    if (!is_string($newPassword) || !is_string($newPasswordConfirm)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid password fields.']);
        exit;
    }

    if ($newPassword !== '' && ($newPassword !== $newPasswordConfirm || strlen($newPassword) < 8)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Password must be at least 8 characters and both fields must match.']);
        exit;
    }

    $adminId = $_SESSION['admin_id'];
    if ($newPassword !== '') {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $conn->prepare(
            "UPDATE admins SET full_name = ?, email = ?, phone = ?, password_hash = ?
             WHERE admin_id = ?"
        );
        $stmt->bind_param('sssss', $fullName, $email, $phone, $hash, $adminId);
    } else {
        $stmt = $conn->prepare(
            "UPDATE admins SET full_name = ?, email = ?, phone = ? WHERE admin_id = ?"
        );
        $stmt->bind_param('ssss', $fullName, $email, $phone, $adminId);
    }

    if (!$stmt->execute()) {
        $stmt->close();
        http_response_code(409);
        echo json_encode(['success' => false, 'message' => 'Could not save the profile. The email may already be in use.']);
        exit;
    }
    $stmt->close();

    $_SESSION['admin_username'] = $fullName;
    $_SESSION['admin_email'] = $email;
    $_SESSION['admin_phone'] = $phone;

    echo json_encode([
        'success' => true,
        'admin' => [
            'adminId' => 'spiceCrustAdmin',
            'username' => $fullName,
            'email' => $email,
            'phone' => $phone
        ]
    ]);
    exit;
}

if ($action !== 'profile') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid admin action.']);
    exit;
}
