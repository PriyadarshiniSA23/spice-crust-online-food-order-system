<?php
header('Content-Type: application/json; charset=utf-8');
session_start();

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
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $passwordHash = '$2y$10$ZoDy1K12S4c.MhBPe/E22uXfhrFu3xGGc4A.I5EhHKZlWe0P8qzbO';
    $email = is_string($email) ? strtolower(trim($email)) : '';

    if (
        !is_string($password) ||
        $email !== 'admin@gmail.com' ||
        !password_verify($password, $passwordHash)
    ) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'The email or password is incorrect.']);
        exit;
    }

    session_regenerate_id(true);
    $_SESSION['admin_authenticated'] = true;
    $_SESSION['admin_email'] = $email;
    $_SESSION['admin_username'] = 'Administrator';
    $_SESSION['admin_csrf_token'] = bin2hex(random_bytes(32));

    echo json_encode([
        'success' => true,
        'admin' => [
            'adminId' => 'spiceCrustAdmin',
            'username' => $_SESSION['admin_username'],
            'email' => $_SESSION['admin_email']
        ]
    ]);
    exit;
}

require_once 'admin-session.php';
requireAdminSession();
requireAdminCsrf();

if ($action !== 'logout') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid admin action.']);
    exit;
}

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}
session_destroy();

echo json_encode(['success' => true, 'message' => 'Signed out successfully.']);
