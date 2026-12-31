<?php
header('Content-Type: application/json; charset=utf-8');
session_start();
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

if (
    !isset($_SESSION['customer_id'], $_SESSION['customer_email']) ||
    !empty($_SESSION['admin_authenticated'])
) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Please log in again.']);
    exit;
}

$submittedToken = $_POST['csrf_token'] ?? '';
if (
    !is_string($submittedToken) ||
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $submittedToken)
) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Your session expired. Please log in again.']);
    exit;
}

require_once 'db.php';

$orderId = trim($_POST['order_id'] ?? '');
$paymentMethod = trim($_POST['payment_method'] ?? '');
$allowedMethods = ['Credit Card', 'Debit Card', 'UPI'];

if (
    !preg_match('/^ORD-[0-9]{6,}$/', $orderId) ||
    !in_array($paymentMethod, $allowedMethods, true)
) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid payment request.']);
    exit;
}

function demoCardNumberValid(string $number): bool
{
    return strlen($number) === 16 && preg_match('/^[0-9]{16}$/', $number) === 1;
}

try {
    $conn->begin_transaction();

    $orderStmt = $conn->prepare(
        "SELECT order_id, customer_id, customer_email, grand_total,
                order_status
         FROM orders
         WHERE order_id = ?
         FOR UPDATE"
    );

    if (!$orderStmt) {
        throw new Exception('Could not prepare order lookup.');
    }

    $orderStmt->bind_param('s', $orderId);
    $orderStmt->execute();
    $order = $orderStmt->get_result()->fetch_assoc();
    $orderStmt->close();

    if (!$order) {
        $conn->rollback();
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Order not found.']);
        exit;
    }

    if (
        $order['customer_id'] !== (string)$_SESSION['customer_id'] ||
        strcasecmp($order['customer_email'], $_SESSION['customer_email']) !== 0
    ) {
        $conn->rollback();
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'You cannot pay for this order.']);
        exit;
    }

    if (!in_array($order['order_status'], ['Pending', 'Pending Payment'], true)) {
        $conn->rollback();
        http_response_code(409);
        echo json_encode([
            'success' => false,
            'message' => 'This order is no longer awaiting payment.'
        ]);
        exit;
    }

    $successfulStmt = $conn->prepare(
        "SELECT payment_id, transaction_id, payment_reference, payment_method,
                payment_amount, paid_at
         FROM payments
         WHERE order_id = ? AND payment_status = 'Successful'
         ORDER BY payment_id DESC
         LIMIT 1"
    );
    $successfulStmt->bind_param('s', $orderId);
    $successfulStmt->execute();
    $successful = $successfulStmt->get_result()->fetch_assoc();
    $successfulStmt->close();

    if ($successful) {
        $confirmedUpdate = $conn->prepare(
            "UPDATE orders SET order_status = 'Confirmed' WHERE order_id = ?"
        );
        $confirmedUpdate->bind_param('s', $orderId);
        $confirmedUpdate->execute();
        $confirmedUpdate->close();
        $conn->commit();
        echo json_encode([
            'success' => true,
            'duplicate' => true,
            'order_id' => $order['order_id'],
            'transaction_reference' => $successful['payment_reference'] ?: $successful['transaction_id'],
            'payment_method' => $successful['payment_method'],
            'amount_paid' => number_format((float)$successful['payment_amount'], 2, '.', ''),
            'paid_at' => $successful['paid_at']
        ]);
        exit;
    }

    $amount = round((float)$order['grand_total'], 2);
    $validationMessage = '';

    if ($paymentMethod === 'UPI') {
        $upiId = trim($_POST['upi_id'] ?? '');
        if (!preg_match('/^[a-zA-Z0-9._-]{2,64}@[a-zA-Z][a-zA-Z0-9]{2,}$/', $upiId)) {
            $validationMessage = 'Enter a valid UPI ID in the format username@bank.';
        }
    } else {
        $cardholderName = trim($_POST['cardholder_name'] ?? '');
        $submittedCardNumber = $_POST['card_number'] ?? '';
        $cardNumber = is_string($submittedCardNumber) ? $submittedCardNumber : '';
        $expiryMonth = filter_var($_POST['expiry_month'] ?? null, FILTER_VALIDATE_INT);
        $expiryYear = filter_var($_POST['expiry_year'] ?? null, FILTER_VALIDATE_INT);
        $cvv = trim($_POST['cvv'] ?? '');

        if ($cardholderName === '') {
            $validationMessage = 'Cardholder name is required.';
        } elseif (!demoCardNumberValid($cardNumber)) {
            $validationMessage = 'Enter a valid looking card number';
        } elseif (
            $expiryMonth === false ||
            $expiryYear === false ||
            $expiryMonth < 1 ||
            $expiryMonth > 12
        ) {
            $validationMessage = 'Enter a valid expiry month and year.';
        } else {
            $currentYear = (int)date('Y');
            $currentMonth = (int)date('n');
            if (
                $expiryYear < $currentYear ||
                ($expiryYear === $currentYear && $expiryMonth < $currentMonth)
            ) {
                $validationMessage = 'The card expiry date is in the past.';
            } elseif (!preg_match('/^[0-9]{3}$/', $cvv)) {
                $validationMessage = 'CVV must contain exactly 3 digits.';
            }
        }
    }

    if ($validationMessage !== '') {
        $failedStmt = $conn->prepare(
            "INSERT INTO payments (
                order_id, payment_method, payment_amount, payment_status,
                transaction_id, payment_reference, paid_at
             ) VALUES (?, ?, ?, 'Failed', NULL, NULL, NULL)"
        );
        $failedStmt->bind_param('ssd', $orderId, $paymentMethod, $amount);

        if (!$failedStmt->execute()) {
            throw new Exception('Could not save failed payment attempt.');
        }
        $failedStmt->close();

        $conn->commit();
        http_response_code(422);
        echo json_encode([
            'success' => false,
            'payment_status' => 'Failed',
            'message' => $validationMessage
        ]);
        exit;
    }

    $transactionId = 'DEMO-' . strtoupper(bin2hex(random_bytes(8)));
    $paymentReference = 'TXN-' . strtoupper(substr(hash('sha256', $orderId . '|' . $transactionId . '|' . microtime(true)), 0, 16));

    $successStmt = $conn->prepare(
        "INSERT INTO payments (
            order_id, payment_method, payment_amount, payment_status,
            transaction_id, payment_reference, paid_at
         ) VALUES (?, ?, ?, 'Successful', ?, ?, CURRENT_TIMESTAMP)"
    );
    $successStmt->bind_param(
        'ssdss',
        $orderId,
        $paymentMethod,
        $amount,
        $transactionId,
        $paymentReference
    );

    if (!$successStmt->execute()) {
        throw new Exception('Could not save successful payment.');
    }
    $successStmt->close();

    $confirmedStatus = 'Confirmed';
    $orderUpdate = $conn->prepare(
        "UPDATE orders
         SET order_status = ?
         WHERE order_id = ?"
    );
    $orderUpdate->bind_param('ss', $confirmedStatus, $orderId);

    if (!$orderUpdate->execute()) {
        throw new Exception('Could not confirm order.');
    }
    $orderUpdate->close();
    unset($_SESSION['pending_checkout_token']);

    $paidAtStmt = $conn->prepare(
        "SELECT DATE_FORMAT(paid_at, '%Y-%m-%d %H:%i:%s') AS paid_at
         FROM payments
         WHERE order_id = ? AND payment_status = 'Successful'
         ORDER BY payment_id DESC
         LIMIT 1"
    );
    $paidAtStmt->bind_param('s', $orderId);
    $paidAtStmt->execute();
    $paidAtRow = $paidAtStmt->get_result()->fetch_assoc();
    $paidAtStmt->close();

    $conn->commit();

    echo json_encode([
        'success' => true,
        'duplicate' => false,
        'order_id' => $order['order_id'],
        'transaction_reference' => $paymentReference,
        'payment_method' => $paymentMethod,
        'amount_paid' => number_format($amount, 2, '.', ''),
        'paid_at' => $paidAtRow['paid_at'] ?? date('Y-m-d H:i:s')
    ]);
} catch (Throwable $error) {
    try {
        $conn->rollback();
    } catch (Throwable $rollbackError) {
        error_log('Payment rollback failed: ' . $rollbackError->getMessage());
    }

    error_log('Dummy payment processing error: ' . $error->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'The payment simulation could not be completed. Please retry.'
    ]);
}

$conn->close();
?>
