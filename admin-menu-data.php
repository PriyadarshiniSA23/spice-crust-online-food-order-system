
<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'db.php';

try {
    $result = $conn->query(
        'SELECT item_id AS id, item_name AS name, description, category, price, image,
                is_available AS available, food_type, duration
         FROM menu_items
         ORDER BY item_id ASC'
    );
    if (!$result) {
        throw new RuntimeException('Could not load menu catalog.');
    }

    $items = [];
    while ($item = $result->fetch_assoc()) {
        $items[] = $item;
    }
    $result->free();

    echo json_encode(['success' => true, 'items' => $items]);
} catch (Throwable $error) {
    error_log('Public menu catalog error: ' . $error->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Could not load menu items.'
    ]);
}
