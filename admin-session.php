<?php
header('Cache-Control: no-store, private');
header('Pragma: no-cache');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function requireAdminSession(): void
{
    if (empty($_SESSION['admin_authenticated'])) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Administrator sign-in is required.'
        ]);
        exit;
    }
}

function requireAdminCsrf(): void
{
    $submittedToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? $_POST['csrf_token'] ?? '';

    if (
        !is_string($submittedToken) ||
        empty($_SESSION['admin_csrf_token']) ||
        !hash_equals($_SESSION['admin_csrf_token'], $submittedToken)
    ) {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'message' => 'Your admin session expired. Sign in again.'
        ]);
        exit;
    }
}
