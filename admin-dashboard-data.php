<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'admin-session.php';
requireAdminSession();
require_once 'db.php';

try {
    $summary = [];
    foreach ([
        'totalMenuItems' => 'menu_items',
        'totalCustomers' => 'customers',
        'totalOrders' => 'orders'
    ] as $key => $table) {
        $result = $conn->query("SELECT COUNT(*) AS total FROM `$table`");
        if (!$result) {
            throw new RuntimeException('Could not load dashboard totals.');
        }
        $summary[$key] = (int)$result->fetch_assoc()['total'];
        $result->free();
    }

    $pendingResult = $conn->query(
        "SELECT COUNT(*) AS total FROM orders WHERE order_status IN ('Pending','Pending Payment')"
    );
    if (!$pendingResult) {
        throw new RuntimeException('Could not load pending order total.');
    }
    $summary['pendingOrders'] = (int)$pendingResult->fetch_assoc()['total'];
    $pendingResult->free();

    $recentResult = $conn->query(
        "SELECT o.order_id, o.customer_name,
                o.grand_total, o.order_status, o.created_at,
                COALESCE((
                    SELECT GROUP_CONCAT(
                        CONCAT(oi.item_name, ' (x', oi.quantity, ')')
                        ORDER BY oi.order_item_id SEPARATOR ', '
                    )
                    FROM order_items oi
                    WHERE oi.order_id = o.order_id
                ), '') AS items
         FROM orders o
         ORDER BY o.created_at DESC, o.order_id DESC
         LIMIT 5"
    );
    if (!$recentResult) {
        throw new RuntimeException('Could not load recent orders.');
    }

    $recentOrders = [];
    while ($row = $recentResult->fetch_assoc()) {
        $recentOrders[] = $row;
    }
    $recentResult->free();

    echo json_encode([
        'success' => true,
        'summary' => $summary,
        'recentOrders' => $recentOrders
    ]);
} catch (Throwable $error) {
    http_response_code(500);
    error_log('Admin dashboard summary error: ' . $error->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Unable to load dashboard summary.'
    ]);
}
