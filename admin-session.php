<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0, private');
header('Pragma: no-cache');
header('Expires: 0');

function isAdminSessionAuthenticated(): bool
{
    return !empty($_SESSION['admin_authenticated']) &&
        !empty($_SESSION['admin_id']) &&
        !empty($_SESSION['admin_csrf_token']) &&
        !isset($_SESSION['customer_id'], $_SESSION['customer_email']);
}

function requireAdminSession(): void
{
    if (!isAdminSessionAuthenticated()) {

        $isAjax = (
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest'
            || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')
        );

        if ($isAjax) {
            http_response_code(401);
            header('Content-Type: application/json; charset=utf-8');

            echo json_encode([
                'success' => false,
                'message' => 'Administrator sign-in is required.'
            ]);
            exit;
        }

        header('Location: admin-login.php');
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
