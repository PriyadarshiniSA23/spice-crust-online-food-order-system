
<?php
header('Content-Type: application/json; charset=utf-8');

require_once 'db.php';

try {
    // Fetch customers and their latest delivery address
    $customersQuery = "
        SELECT
            c.customer_id,
            c.full_name,
            c.email,
            c.phone,
            (
                SELECT o.delivery_address
                FROM orders o
                WHERE o.customer_id = c.customer_id
                ORDER BY o.created_at DESC, o.order_id DESC
                LIMIT 1
            ) AS address
        FROM customers c
        ORDER BY c.created_at DESC
    ";

    $customersResult = $conn->query($customersQuery);

    $customers = [];

    while ($row = $customersResult->fetch_assoc()) {
        $customers[] = $row;
    }

    // Fetch all orders
    $ordersQuery = "
        SELECT
            order_id,
            customer_id,
            customer_name,
            customer_email,
            customer_phone,
            delivery_address,
            grand_total,
            order_status,
            created_at
        FROM orders
        ORDER BY created_at DESC, order_id DESC
    ";

    $ordersResult = $conn->query($ordersQuery);

    $orders = [];

    while ($row = $ordersResult->fetch_assoc()) {
        $orders[] = $row;
    }

    // Fetch all individual order items
    $itemsQuery = "
        SELECT
            order_id,
            item_name,
            quantity,
            unit_price,
            line_total
        FROM order_items
        ORDER BY order_item_id DESC
    ";

    $itemsResult = $conn->query($itemsQuery);

    $orderItems = [];

    while ($row = $itemsResult->fetch_assoc()) {
        $orderItems[] = $row;
    }

    echo json_encode([
        'success' => true,
        'customers' => $customers,
        'orders' => $orders,
        'orderItems' => $orderItems
    ]);

} catch (Throwable $error) {
    http_response_code(500);

    error_log('Admin dashboard data error: ' . $error->getMessage());

    echo json_encode([
        'success' => false,
        'message' => 'Unable to load dashboard data.'
    ]);
}
?>
