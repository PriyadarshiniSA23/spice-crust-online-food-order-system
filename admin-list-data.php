<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'admin-session.php';
requireAdminSession();
require_once 'db.php';

function bindAdminQueryParams(mysqli_stmt $statement, string $types, array &$params): void
{
    if ($types === '') {
        return;
    }

    $values = [$types];
    foreach ($params as $index => &$value) {
        $values[] = &$value;
    }
    unset($value);

    call_user_func_array([$statement, 'bind_param'], $values);
}

$module = $_GET['module'] ?? '';
$search = $_GET['search'] ?? '';
$pageInput = $_GET['page'] ?? '1';
$pageValue = is_string($pageInput) ? filter_var($pageInput, FILTER_VALIDATE_INT) : false;
$sort = $_GET['sort'] ?? '';
$directionInput = $_GET['direction'] ?? 'asc';
$direction = is_string($directionInput) ? strtolower($directionInput) : '';

if (
    !is_string($module) ||
    !is_string($search) ||
    !is_string($sort) ||
    !in_array($module, ['menu', 'customers', 'orders', 'order-items'], true) ||
    strlen($search) > 100 ||
    $pageValue === false ||
    $pageValue < 1 ||
    !in_array($direction, ['asc', 'desc'], true)
) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid list query.']);
    exit;
}

$pageSize = 10;
$searchTerm = '%' . $search . '%';
$searchConditions = '';
$searchParams = [];
$sortColumns = [];
$defaultSort = '';
$tieBreaker = '';
$fromSql = '';
$selectSql = '';

switch ($module) {
    case 'menu':
        $fromSql = 'FROM menu_items m';
        $selectSql = 'SELECT m.item_id, m.item_name, m.description, m.category,
                             m.price, m.image, m.is_available, m.created_at ';
        $searchConditions = $search === '' ? '' :
            "WHERE m.item_name LIKE ? OR COALESCE(m.category, '') LIKE ?
                  OR CAST(m.price AS CHAR) LIKE ?
                  OR IF(m.is_available = 1, 'available', 'unavailable') LIKE ?";
        $searchParams = $search === '' ? [] : [
            $searchTerm, $searchTerm, $searchTerm, $searchTerm
        ];
        $sortColumns = [
            'item_name' => 'm.item_name',
            'category' => 'm.category',
            'price' => 'm.price',
            'is_available' => 'm.is_available',
            'created_at' => 'm.created_at'
        ];
        $defaultSort = 'item_name';
        $tieBreaker = 'm.item_id';
        break;

    case 'customers':
        $fromSql = 'FROM customers c';
        $selectSql = "SELECT c.customer_number, c.customer_id, c.full_name,
                             c.email, c.phone, c.created_at,
                             (SELECT o.delivery_address
                              FROM orders o
                              WHERE o.customer_id = c.customer_id
                              ORDER BY o.created_at DESC, o.order_id DESC
                              LIMIT 1) AS address ";
        $searchConditions = $search === '' ? '' :
            "WHERE c.customer_id LIKE ? OR c.full_name LIKE ?
                  OR c.email LIKE ? OR c.phone LIKE ?";
        $searchParams = $search === '' ? [] : [
            $searchTerm, $searchTerm, $searchTerm, $searchTerm
        ];
        $sortColumns = [
            'customer_number' => 'c.customer_number',
            'customer_id' => 'c.customer_id',
            'full_name' => 'c.full_name',
            'email' => 'c.email',
            'created_at' => 'c.created_at'
        ];
        $defaultSort = 'created_at';
        $tieBreaker = 'c.customer_id';
        break;

    case 'orders':
        $fromSql = 'FROM orders o';
        $selectSql = "SELECT o.order_number, o.order_id, o.customer_id,
                             o.customer_name, o.customer_email, o.customer_phone,
                             o.delivery_address, o.grand_total, o.order_status,
                             o.created_at,
                             COALESCE((SELECT p.payment_status
                                       FROM payments p
                                       WHERE p.order_id = o.order_id
                                       ORDER BY p.payment_id DESC
                                       LIMIT 1), 'Unpaid') AS payment_status ";
        $searchConditions = $search === '' ? '' :
            "WHERE o.order_id LIKE ? OR COALESCE(o.customer_id, '') LIKE ?
                  OR o.customer_name LIKE ? OR o.order_status LIKE ?
                  OR DATE_FORMAT(o.created_at, '%Y-%m-%d') LIKE ?";
        $searchParams = $search === '' ? [] : [
            $searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm
        ];
        $sortColumns = [
            'order_number' => 'o.order_number',
            'order_id' => 'o.order_id',
            'customer_id' => 'o.customer_id',
            'customer_name' => 'o.customer_name',
            'grand_total' => 'o.grand_total',
            'order_status' => 'o.order_status',
            'created_at' => 'o.created_at'
        ];
        $defaultSort = 'created_at';
        $tieBreaker = 'o.order_id';
        break;

    case 'order-items':
        $fromSql = 'FROM order_items oi JOIN orders o ON o.order_id = oi.order_id';
        $selectSql = 'SELECT oi.order_item_id, oi.order_id, o.order_number,
                             o.customer_id, o.customer_name, o.customer_email,
                             oi.item_id, oi.item_name, oi.unit_price,
                             oi.quantity, oi.line_total ';
        $searchConditions = $search === '' ? '' :
            "WHERE oi.order_id LIKE ? OR CAST(oi.item_id AS CHAR) LIKE ?
                  OR oi.item_name LIKE ?";
        $searchParams = $search === '' ? [] : [
            $searchTerm, $searchTerm, $searchTerm
        ];
        $sortColumns = [
            'order_id' => 'oi.order_id',
            'item_id' => 'oi.item_id',
            'item_name' => 'oi.item_name',
            'unit_price' => 'oi.unit_price',
            'quantity' => 'oi.quantity',
            'line_total' => 'oi.line_total'
        ];
        $defaultSort = 'order_id';
        $tieBreaker = 'oi.order_item_id';
        break;
}

if ($sort !== '' && !array_key_exists($sort, $sortColumns)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid sort field.']);
    exit;
}

$sortColumn = $sortColumns[$sort] ?? $sortColumns[$defaultSort];
$sortDirection = $direction === 'desc' ? 'DESC' : 'ASC';

try {
    $countStmt = $conn->prepare(
        'SELECT COUNT(*) AS total ' . $fromSql . ' ' . $searchConditions
    );
    if (!$countStmt) {
        throw new RuntimeException('Could not prepare list count.');
    }
    $countParams = $searchParams;
    bindAdminQueryParams($countStmt, str_repeat('s', count($countParams)), $countParams);
    $countStmt->execute();
    $total = (int)$countStmt->get_result()->fetch_assoc()['total'];
    $countStmt->close();

    $totalPages = max(1, (int)ceil($total / $pageSize));
    $page = min((int)$pageValue, $totalPages);
    $offset = ($page - 1) * $pageSize;
    $listStmt = $conn->prepare(
        $selectSql . $fromSql . ' ' . $searchConditions .
        " ORDER BY $sortColumn $sortDirection, $tieBreaker ASC LIMIT ? OFFSET ?"
    );
    if (!$listStmt) {
        throw new RuntimeException('Could not prepare list query.');
    }

    $listParams = array_merge($searchParams, [$pageSize, $offset]);
    $listTypes = str_repeat('s', count($searchParams)) . 'ii';
    bindAdminQueryParams($listStmt, $listTypes, $listParams);
    $listStmt->execute();
    $result = $listStmt->get_result();
    $records = [];
    while ($row = $result->fetch_assoc()) {
        $records[] = $row;
    }
    $listStmt->close();

    echo json_encode([
        'success' => true,
        'module' => $module,
        'records' => $records,
        'page' => $page,
        'pageSize' => $pageSize,
        'total' => $total,
        'totalPages' => $totalPages
    ]);
} catch (Throwable $error) {
    error_log('Admin list query error: ' . $error->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Could not load this list.']);
}
