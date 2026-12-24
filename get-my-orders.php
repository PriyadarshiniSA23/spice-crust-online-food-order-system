
<?php
header('Content-Type: application/json');

require_once 'db.php';

$email = trim($_GET['email'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Invalid customer email.'
    ]);
    exit;
}

$sql = "
    SELECT
        o.order_id,
        o.customer_name,
        o.customer_phone,
        DATE_FORMAT(o.created_at, '%d %b %Y') AS order_date,
        o.grand_total,
        o.order_status,
        GROUP_CONCAT(
            CONCAT(oi.item_name, ' x ', oi.quantity)
            ORDER BY oi.order_item_id
            SEPARATOR ', '
        ) AS food_items
    FROM orders o
    LEFT JOIN order_items oi ON o.order_id = oi.order_id
    WHERE o.customer_email = ?
    GROUP BY o.order_id
    ORDER BY o.created_at DESC
";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Unable to retrieve orders.'
    ]);
    exit;
}

$stmt->bind_param('s', $email);

if (!$stmt->execute()) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Unable to retrieve orders.'
    ]);
    $stmt->close();
    exit;
}

$result = $stmt->get_result();
$orders = [];

while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}

$stmt->close();

echo json_encode([
    'success' => true,
    'orders' => $orders
]);

$conn->close();
?>
