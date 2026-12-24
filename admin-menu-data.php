
<?php
header('Content-Type: application/json; charset=utf-8');

require_once 'db.php';

try {
    $sql = "SELECT item_id, item_name, category, price, image, is_available
            FROM menu_items
            ORDER BY item_id ASC";

    $result = $conn->query($sql);

    $menuItems = [];

    while ($row = $result->fetch_assoc()) {
        $menuItems[] = [
            'id' => (int)$row['item_id'],
            'name' => $row['item_name'],
            'category' => $row['category'],
            'price' => (float)$row['price'],
            'image' => $row['image'] ?? '',
            'available' => (bool)$row['is_available']
        ];
    }

    echo json_encode([
        'success' => true,
        'items' => $menuItems
    ]);

} catch (Throwable $error) {
    error_log('Menu data error: ' . $error->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Could not load menu items.'
    ]);
}
?>
