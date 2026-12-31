<?php
header('Content-Type: application/json');

session_start();
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

if (
    !isset($_SESSION['customer_id'], $_SESSION['customer_email']) ||
    !empty($_SESSION['admin_authenticated'])
) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'Please log in again.'
    ]);
    exit;
}

require_once 'db.php';

$email = $_SESSION['customer_email'];

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Invalid customer email.'
    ]);
    exit;
}

try {
    $conn->begin_transaction();
    resequenceDisplayNumbers($conn, 'customers');
    $conn->commit();
} catch (Throwable $error) {
    $conn->rollback();
    error_log('Order display-number refresh error: ' . $error->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Unable to retrieve orders.'
    ]);
    exit;
}

$customerStmt = $conn->prepare(
    "SELECT customer_number
     FROM customers
     WHERE customer_id = ?
     LIMIT 1"
);
$customerStmt->bind_param('s', $_SESSION['customer_id']);
$customerStmt->execute();
$customerRow = $customerStmt->get_result()->fetch_assoc();
$customerStmt->close();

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
    ORDER BY o.created_at DESC, o.order_id DESC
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
    'customer_id' => (string)$_SESSION['customer_id'],
    'customer_number' => (int)($customerRow['customer_number'] ?? 0),
    'orders' => $orders
]);

$conn->close();
?>
