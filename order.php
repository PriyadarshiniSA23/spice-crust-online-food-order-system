
<?php
require_once 'db.php';

/*
 * STEP 1: LOAD AVAILABLE MENU ITEMS FROM MYSQL
 *
 * The database is now the main source of menu names and prices.
 * Unavailable items are excluded.
 */

$menuCatalog = [];
$menuLoadError = false;

$menuResult = $conn->query("
    SELECT item_id, item_name, price
    FROM menu_items
    WHERE is_available = 1
    ORDER BY item_id ASC
");

if ($menuResult) {
    while ($menuRow = $menuResult->fetch_assoc()) {
        $menuCatalog[(int)$menuRow["item_id"]] = [
            "name" => $menuRow["item_name"],
            "price" => (float)$menuRow["price"]
        ];
    }

    $menuResult->free();
} else {
    $menuLoadError = true;
    error_log("Menu loading failed: " . $conn->error);
}

$deliveryFeeAmount = 30;
$gstRatePercent = 5;
$platformHandlingFee = 5;

$orderMessage = "";
$orderData = [];

$formValues = [
    "name" => "",
    "email" => "",
    "phone" => "",
    "address" => ""
];

/*
 * STEP 2: PROCESS ORDER FORM SUBMISSION
 */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $readPostString = static function (string $key): string {
        $value = $_POST[$key] ?? "";
        return is_string($value) ? trim($value) : "";
    };

    $name = $readPostString("customerName");
    $email = $readPostString("customerEmail");
    $phone = $readPostString("customerPhone");
    $address = $readPostString("deliveryAddress");

    $submittedItems = $_POST["items"] ?? null;

    $formValues = [
        "name" => $name,
        "email" => $email,
        "phone" => $phone,
        "address" => $address
    ];

    if ($menuLoadError) {

        $orderMessage = "We could not load the menu. Please try again.";

    } elseif ($name === "" || $email === "" || $phone === "" || $address === "") {

        $orderMessage = "Please fill in all required fields.";

    } elseif (strlen($name) > 120 || strlen($address) > 500) {

        $orderMessage = "Please check the length of your name or delivery address.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $orderMessage = "Please enter a valid email address.";

    } else {

        /*
         * PHONE NUMBER VALIDATION
         */

        $phoneDigits = preg_replace('/[\s()+-]/', '', $phone);

        if (strlen($phoneDigits) === 12 && substr($phoneDigits, 0, 2) === "91") {
            $phoneDigits = substr($phoneDigits, 2);
        }

        if (!preg_match("/^[6-9][0-9]{9}$/", $phoneDigits)) {

            $orderMessage = "Please enter a valid phone number.";

        } elseif (!is_array($submittedItems) || count($submittedItems) === 0) {

            $orderMessage = "Please add at least one item to your cart.";

        } elseif (count($submittedItems) > count($menuCatalog)) {

            $orderMessage = "The submitted cart contains too many items.";

        } else {

            /*
             * STEP 3: VALIDATE CART ITEMS USING MYSQL DATA
             *
             * Prices and names come from the database.
             * Browser-submitted prices are never trusted.
             */

            $validatedItems = [];
            $seenItemIds = [];
            $itemSubtotal = 0;

            foreach ($submittedItems as $submittedItem) {

                if (!is_array($submittedItem)) {
                    $orderMessage = "One or more selected food items are invalid.";
                    break;
                }

                $itemIdValue = $submittedItem["id"] ?? null;
                $quantityValue = $submittedItem["quantity"] ?? null;

                if (!is_string($itemIdValue) || !is_string($quantityValue)) {
                    $orderMessage = "One or more selected food items are invalid.";
                    break;
                }

                $itemId = filter_var($itemIdValue, FILTER_VALIDATE_INT);
                $quantity = filter_var($quantityValue, FILTER_VALIDATE_INT);

                if (
                    $itemId === false ||
                    !isset($menuCatalog[$itemId]) ||
                    isset($seenItemIds[$itemId])
                ) {
                    $orderMessage = "One or more selected food items are invalid or unavailable.";
                    break;
                }

                if ($quantity === false || $quantity < 1 || $quantity > 25) {
                    $orderMessage = "Quantity must be between 1 and 25.";
                    break;
                }

                $seenItemIds[$itemId] = true;

                // Get the latest name and price directly from MySQL.
                $menuItem = $menuCatalog[$itemId];

                $unitPrice = (float)$menuItem["price"];
                $lineTotal = round($unitPrice * $quantity, 2);

                $itemSubtotal += $lineTotal;

                $validatedItems[] = [
                    "id" => $itemId,
                    "name" => $menuItem["name"],
                    "price" => $unitPrice,
                    "quantity" => $quantity,
                    "subtotal" => $lineTotal
                ];
            }

            /*
             * STEP 4: CALCULATE BILL USING DATABASE PRICES
             */

            if ($orderMessage === "" && count($validatedItems) > 0) {

                $itemSubtotal = round($itemSubtotal, 2);

                $deliveryFee = $deliveryFeeAmount;

                $gstAmount = round(
                    $itemSubtotal * $gstRatePercent / 100,
                    2
                );

                $calculatedTotal = round(
                    $itemSubtotal +
                    $deliveryFee +
                    $gstAmount +
                    $platformHandlingFee,
                    2
                );

                try {

                    $conn->begin_transaction();

                    /*
                     * STEP 5: SAVE CUSTOMER DETAILS
                     *
                     * If the email already exists, update the existing
                     * customer's name and phone number.
                     */

                    $customerSql = "
                        INSERT INTO customers (full_name, email, phone)
                        VALUES (?, ?, ?)
                        ON DUPLICATE KEY UPDATE
                            customer_id = LAST_INSERT_ID(customer_id),
                            full_name = VALUES(full_name),
                            phone = VALUES(phone)
                    ";

                    $customerStmt = $conn->prepare($customerSql);

                    if (!$customerStmt) {
                        throw new Exception("Could not prepare customer statement.");
                    }

                    $customerStmt->bind_param(
                        "sss",
                        $name,
                        $email,
                        $phone
                    );

                    if (!$customerStmt->execute()) {
                        throw new Exception("Could not save customer details.");
                    }

                    $customerId = (int)$conn->insert_id;

                    $customerStmt->close();


                    /*
                     * STEP 6: SAVE MAIN ORDER DETAILS
                     */

                    $orderStatus = "Pending";

                    $orderSql = "
                        INSERT INTO orders (
                            customer_id,
                            customer_name,
                            customer_email,
                            customer_phone,
                            delivery_address,
                            subtotal,
                            delivery_fee,
                            gst_amount,
                            platform_fee,
                            grand_total,
                            order_status
                        )
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ";

                    $orderStmt = $conn->prepare($orderSql);

                    if (!$orderStmt) {
                        throw new Exception("Could not prepare order statement.");
                    }

                    $orderStmt->bind_param(
                        "issssddddds",
                        $customerId,
                        $name,
                        $email,
                        $phone,
                        $address,
                        $itemSubtotal,
                        $deliveryFee,
                        $gstAmount,
                        $platformHandlingFee,
                        $calculatedTotal,
                        $orderStatus
                    );

                    if (!$orderStmt->execute()) {
                        throw new Exception("Could not save order details.");
                    }

                    $databaseOrderId = (int)$conn->insert_id;

                    $orderStmt->close();


                    /*
                     * STEP 7: SAVE INDIVIDUAL ORDER ITEMS
                     */

                    $orderItemSql = "
                        INSERT INTO order_items (
                            order_id,
                            item_id,
                            item_name,
                            unit_price,
                            quantity,
                            line_total
                        )
                        VALUES (?, ?, ?, ?, ?, ?)
                    ";

                    $orderItemStmt = $conn->prepare($orderItemSql);

                    if (!$orderItemStmt) {
                        throw new Exception("Could not prepare order item statement.");
                    }

                    foreach ($validatedItems as $item) {

                        $itemId = (int)$item["id"];
                        $itemName = $item["name"];
                        $unitPrice = (float)$item["price"];
                        $quantity = (int)$item["quantity"];
                        $lineTotal = (float)$item["subtotal"];

                        $orderItemStmt->bind_param(
                            "iisdid",
                            $databaseOrderId,
                            $itemId,
                            $itemName,
                            $unitPrice,
                            $quantity,
                            $lineTotal
                        );

                        if (!$orderItemStmt->execute()) {
                            throw new Exception(
                                "Could not save one or more ordered food items."
                            );
                        }
                    }

                    $orderItemStmt->close();


                    /*
                     * STEP 8: COMMIT DATABASE TRANSACTION
                     *
                     * All customer, order and order-item records
                     * are saved together.
                     */

                    $conn->commit();


                    /*
                     * STEP 9: PREPARE ORDER CONFIRMATION
                     */

                    $orderData = [
                        "orderId" => "ORD-" . str_pad(
                            (string)$databaseOrderId,
                            6,
                            "0",
                            STR_PAD_LEFT
                        ),
                        "name" => $name,
                        "email" => $email,
                        "phone" => $phone,
                        "address" => $address,
                        "items" => $validatedItems,
                        "itemSubtotal" => $itemSubtotal,
                        "deliveryFee" => $deliveryFee,
                        "gstRatePercent" => $gstRatePercent,
                        "gstAmount" => $gstAmount,
                        "platformHandlingFee" => $platformHandlingFee,
                        "totalAmount" => $calculatedTotal,
                        "orderDate" => date("Y-m-d")
                    ];

                } catch (Throwable $error) {

                    try {
                        $conn->rollback();
                    } catch (Throwable $rollbackError) {
                        error_log(
                            "Order rollback failed: " .
                            $rollbackError->getMessage()
                        );
                    }

                    error_log(
                        "Order database save failed: " .
                        $error->getMessage()
                    );

                    $orderMessage = "We could not save your order. Please try again.";

                    $orderData = [];
                }
            }
        }
    }
}
?>

<?php include 'header.php'; ?>
<?php include 'navbar.php'; ?>

<main>

    <!-- PHP Validation Messages -->
    <?php if ($orderMessage !== ""): ?>

        <div class="container mt-4">
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle me-2"></i>

                <?= htmlspecialchars(
                    $orderMessage,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>

            </div>
        </div>

    <?php endif; ?>


    <!-- Successful Order Submission -->
    <?php if (!empty($orderData)): ?>

        <div class="container mt-4">

            <div class="alert alert-success rounded-4 shadow-sm">

                <h4 class="fw-bold">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    Order Submitted Successfully!
                </h4>

                <p class="mb-1">
                    <strong>Order ID:</strong>

                    <?= htmlspecialchars(
                        $orderData["orderId"],
                        ENT_QUOTES,
                        "UTF-8"
                    ) ?>

                </p>

                <p>
                    <strong>Customer Name:</strong>

                    <?= htmlspecialchars(
                        $orderData["name"],
                        ENT_QUOTES,
                        "UTF-8"
                    ) ?>

                </p>

                <p>
                    <strong>Email:</strong>

                    <?= htmlspecialchars(
                        $orderData["email"],
                        ENT_QUOTES,
                        "UTF-8"
                    ) ?>

                </p>

                <p>
                    <strong>Phone:</strong>

                    <?= htmlspecialchars(
                        $orderData["phone"],
                        ENT_QUOTES,
                        "UTF-8"
                    ) ?>

                </p>

                <p>
                    <strong>Delivery Address:</strong>

                    <?= htmlspecialchars(
                        $orderData["address"],
                        ENT_QUOTES,
                        "UTF-8"
                    ) ?>

                </p>


                <div class="table-custom-wrapper bg-white">

                    <div class="table-responsive">

                        <table class="table table-custom mb-0">

                            <thead>
                                <tr>
                                    <th scope="col">Food Item</th>
                                    <th scope="col">Unit Price</th>
                                    <th scope="col">Quantity</th>
                                    <th scope="col">Subtotal</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php foreach ($orderData["items"] as $item): ?>

                                    <tr>

                                        <td>
                                            <?= htmlspecialchars(
                                                $item["name"],
                                                ENT_QUOTES,
                                                "UTF-8"
                                            ) ?>
                                        </td>

                                        <td>
                                            ₹<?= number_format(
                                                $item["price"],
                                                2
                                            ) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars(
                                                (string)$item["quantity"],
                                                ENT_QUOTES,
                                                "UTF-8"
                                            ) ?>
                                        </td>

                                        <td class="fw-bold">
                                            ₹<?= number_format(
                                                $item["subtotal"],
                                                2
                                            ) ?>
                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                            <tfoot>

                                <tr>
                                    <th colspan="3" class="text-end">
                                        Item Subtotal
                                    </th>

                                    <th>
                                        ₹<?= number_format(
                                            $orderData["itemSubtotal"],
                                            2
                                        ) ?>
                                    </th>
                                </tr>

                                <tr>
                                    <th colspan="3" class="text-end">
                                        Delivery Fee
                                    </th>

                                    <th>
                                        ₹<?= number_format(
                                            $orderData["deliveryFee"],
                                            2
                                        ) ?>
                                    </th>
                                </tr>

                                <tr>
                                    <th colspan="3" class="text-end">
                                        GST (<?= htmlspecialchars(
                                            (string)$orderData["gstRatePercent"],
                                            ENT_QUOTES,
                                            "UTF-8"
                                        ) ?>%)
                                    </th>

                                    <th>
                                        ₹<?= number_format(
                                            $orderData["gstAmount"],
                                            2
                                        ) ?>
                                    </th>
                                </tr>

                                <tr>
                                    <th colspan="3" class="text-end">
                                        Platform / Handling Fee
                                    </th>

                                    <th>
                                        ₹<?= number_format(
                                            $orderData["platformHandlingFee"],
                                            2
                                        ) ?>
                                    </th>
                                </tr>

                                <tr>
                                    <th colspan="3" class="text-end">
                                        Grand Total
                                    </th>

                                    <th class="text-danger">
                                        ₹<?= number_format(
                                            $orderData["totalAmount"],
                                            2
                                        ) ?>
                                    </th>
                                </tr>

                            </tfoot>

                        </table>

                    </div>

                </div>

                <p class="mb-0 text-muted small mt-3">
                    Your order and food item details have been saved successfully in our database.
                </p>

            </div>

        </div>

        <script>
          localStorage.removeItem("spiceCrustCart");
          localStorage.removeItem("selectedOrderItemId");
        </script>

    <?php endif; ?>


    <!-- Page Banner -->
    <section class="page-banner">

        <div class="container">

            <nav aria-label="breadcrumb">

                <ol class="breadcrumb small mb-2">

                    <li class="breadcrumb-item">
                        <a href="index.php">Home</a>
                    </li>

                    <li class="breadcrumb-item active" aria-current="page">
                        Place Order
                    </li>

                </ol>

            </nav>

            <h1 class="fw-bold mb-1">
                Complete Your Food Order
            </h1>

            <p class="mb-0 opacity-75">
                Review your selected items, adjust quantities, and enter your delivery details.
            </p>

        </div>

    </section>


    <!-- Order Form Section -->
    <section class="py-5">

        <div class="container">

            <div id="emptyCartMessage"
                 class="alert alert-warning border-0 rounded-4 shadow-sm d-none mb-4">

                <i class="bi bi-bag-heart-fill me-2"></i>

                Your cart is empty.

                <a href="menu.php" class="alert-link">
                    Browse the menu
                </a>

                to add items before ordering.

            </div>


            <div class="row g-4<?= !empty($orderData) ? " d-none" : "" ?>">


                <!-- Left: Customer & Food Order Form -->
                <div class="col-lg-8">

                    <div class="surface-card p-4 p-md-5">

                        <div class="d-flex align-items-center gap-2 mb-4 pb-2 border-bottom">

                            <i class="bi bi-clipboard2-check fs-4 text-warning"></i>

                            <h3 class="fw-bold mb-0">
                                Delivery &amp; Order Details
                            </h3>

                        </div>


                        <form id="foodOrderForm"
                              data-delivery-fee="<?= $deliveryFeeAmount ?>"
                              data-gst-rate="<?= $gstRatePercent ?>"
                              data-platform-fee="<?= $platformHandlingFee ?>"
                              data-order-complete="<?= !empty($orderData) ? "true" : "false" ?>"
                              method="POST"
                              action="order.php"
                              class="needs-validation"
                              novalidate>


                            <div class="row g-3">


                                <div class="col-12">

                                    <div class="table-custom-wrapper">

                                        <div class="table-responsive">

                                            <table class="table table-hover table-custom mb-0">

                                                <thead>
                                                    <tr>
                                                        <th scope="col">Food Item</th>
                                                        <th scope="col">Price</th>
                                                        <th scope="col">Quantity</th>
                                                        <th scope="col">Subtotal</th>
                                                        <th scope="col" class="text-end">Remove</th>
                                                    </tr>
                                                </thead>

                                                <tbody id="orderCartItems"></tbody>

                                            </table>

                                        </div>

                                    </div>

                                    <div id="orderItemsHiddenInputs"></div>

                                </div>


                                <!-- Customer Name -->
                                <div class="col-md-6">

                                    <label for="customerName" class="form-label fw-semibold">
                                        Customer Name <span class="text-danger">*</span>
                                    </label>

                                    <input type="text"
                                           class="form-control"
                                           id="customerName"
                                           name="customerName"
                                           placeholder="e.g., Priya Sharma"
                                           value="<?= htmlspecialchars(
                                               $formValues["name"],
                                               ENT_QUOTES,
                                               "UTF-8"
                                           ) ?>"
                                           required>

                                    <div class="invalid-feedback">
                                        Please enter your full name.
                                    </div>

                                </div>


                                <!-- Email Address -->
                                <div class="col-md-6">

                                    <label for="customerEmail" class="form-label fw-semibold">
                                        Email Address <span class="text-danger">*</span>
                                    </label>

                                    <input type="email"
                                           class="form-control"
                                           id="customerEmail"
                                           name="customerEmail"
                                           placeholder="e.g., priya@example.com"
                                           value="<?= htmlspecialchars(
                                               $formValues["email"],
                                               ENT_QUOTES,
                                               "UTF-8"
                                           ) ?>"
                                           required>

                                    <div class="invalid-feedback">
                                        Please enter a valid email address.
                                    </div>

                                </div>


                                <!-- Phone Number -->
                                <div class="col-md-6">

                                    <label for="customerPhone" class="form-label fw-semibold">
                                        Phone Number <span class="text-danger">*</span>
                                    </label>

                                    <input type="tel"
                                           class="form-control"
                                           id="customerPhone"
                                           name="customerPhone"
                                           placeholder="e.g., +91 98765 43210"
                                           pattern="[0-9+\-\s]{10,15}"
                                           value="<?= htmlspecialchars(
                                               $formValues["phone"],
                                               ENT_QUOTES,
                                               "UTF-8"
                                           ) ?>"
                                           required>

                                    <div class="invalid-feedback">
                                        Please enter a valid phone number.
                                    </div>

                                </div>


                                <!-- Delivery Address -->
                                <div class="col-12">

                                    <label for="deliveryAddress" class="form-label fw-semibold">
                                        Delivery Address <span class="text-danger">*</span>
                                    </label>

                                    <textarea class="form-control"
                                              id="deliveryAddress"
                                              name="deliveryAddress"
                                              rows="3"
                                              placeholder="House / Flat No., Street Name, Landmark, City &amp; PIN Code"
                                              required><?= htmlspecialchars(
                                                  $formValues["address"],
                                                  ENT_QUOTES,
                                                  "UTF-8"
                                              ) ?></textarea>

                                    <div class="invalid-feedback">
                                        Please enter your complete delivery address.
                                    </div>

                                </div>


                                <!-- Submit Button -->
                                <div class="col-12 pt-2">

                                    <button type="submit"
                                            class="btn btn-brand btn-lg w-100 py-3">

                                        <i class="bi bi-bag-check-fill me-2"></i>
                                        Place Order

                                    </button>

                                </div>


                            </div>

                        </form>

                    </div>

                </div>


                <!-- Right: Live Bill Summary -->
                <div class="col-lg-4">

                    <div class="surface-card p-4 sticky-lg-top" style="top: 96px;">

                        <h4 class="fw-bold mb-3">
                            Order Bill Summary
                        </h4>


                        <div class="p-3 rounded-4 mb-3"
                             style="background-color: var(--cream-bg); border: 1px dashed var(--primary-orange);">


                            <div class="d-flex justify-content-between mb-2">

                                <span class="text-muted">
                                    Items in your order
                                </span>

                                <span id="cartItemCount" class="fw-semibold">
                                    0
                                </span>

                            </div>


                            <div class="d-flex justify-content-between mb-2">

                                <span class="text-muted">
                                    Item Subtotal
                                </span>

                                <span id="cartItemSubtotalDisplay" class="fw-semibold">
                                    ₹0.00
                                </span>

                            </div>


                            <div class="d-flex justify-content-between mb-2">

                                <span class="text-muted">
                                    Delivery Fee
                                </span>

                                <span id="cartDeliveryFeeDisplay" class="fw-semibold">
                                    ₹0.00
                                </span>

                            </div>


                            <div class="d-flex justify-content-between mb-2">

                                <span class="text-muted">
                                    GST (<?= htmlspecialchars(
                                        (string)$gstRatePercent,
                                        ENT_QUOTES,
                                        "UTF-8"
                                    ) ?>%)
                                </span>

                                <span id="cartGstDisplay" class="fw-semibold">
                                    ₹0.00
                                </span>

                            </div>


                            <div class="d-flex justify-content-between mb-2">

                                <span class="text-muted">
                                    Platform / Handling Fee
                                </span>

                                <span id="cartPlatformFeeDisplay" class="fw-semibold">
                                    ₹0.00
                                </span>

                            </div>


                            <hr class="my-2">


                            <div class="d-flex justify-content-between align-items-center">

                                <span class="fw-bold fs-5">
                                    Grand Total
                                </span>

                                <span id="cartTotalDisplay"
                                      class="fw-extrabold fs-4 text-danger">
                                    ₹0.00
                                </span>

                            </div>


                        </div>


                        <ul class="list-unstyled small mb-0 d-grid gap-2">

                            <li>
                                <i class="bi bi-check2-circle text-success me-2"></i>
                                Cash on Delivery &amp; UPI Supported
                            </li>

                            <li>
                                <i class="bi bi-check2-circle text-success me-2"></i>
                                Tamper-proof thermal packaging
                            </li>

                            <li>
                                <i class="bi bi-check2-circle text-success me-2"></i>
                                Estimated arrival: 25–30 minutes
                            </li>

                        </ul>


                    </div>

                </div>


            </div>

        </div>

    </section>

</main>


<!-- Order Confirmation Modal -->
<div class="modal fade"
     id="orderSuccessModal"
     tabindex="-1"
     aria-labelledby="orderSuccessModalLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content rounded-4 border-0 shadow-lg">

            <div class="modal-body text-center p-4 p-md-5">

                <div class="mb-3">

                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success-subtle text-success"
                          style="width: 72px; height: 72px;">

                        <i class="bi bi-check-lg fs-1"></i>

                    </span>

                </div>


                <h3 id="orderSuccessModalLabel" class="fw-bold mb-2">
                    Order Placed Successfully!
                </h3>


                <p class="text-muted mb-4">

                    Thank you, <strong id="confirmCustomerName">Guest</strong>!

                    Our kitchen has received your order.

                </p>


                <div class="p-3 rounded-4 text-start mb-4"
                     style="background-color: var(--cream-bg);">


                    <div class="d-flex justify-content-between mb-1">

                        <span class="text-muted small">
                            Order ID:
                        </span>

                        <strong id="confirmOrderId" class="small">
                            #ORD-1051
                        </strong>

                    </div>


                    <div class="d-flex justify-content-between mb-1">

                        <span class="text-muted small">
                            Dish:
                        </span>

                        <strong id="confirmDishDetails" class="small">
                            Hyderabadi Biryani × 1
                        </strong>

                    </div>


                    <div class="d-flex justify-content-between">

                        <span class="text-muted small">
                            Grand Total:
                        </span>

                        <strong id="confirmTotalAmount" class="small text-danger">
                            <?= !empty($orderData)
                                ? "₹" . number_format($orderData["totalAmount"], 2)
                                : "₹0.00" ?>
                        </strong>

                    </div>


                </div>


                <div class="d-flex flex-column flex-sm-row gap-2 justify-content-center">

                    <a href="my-orders.php" class="btn btn-brand px-4">
                        Track in My Orders
                    </a>

                    <button type="button"
                            class="btn btn-cream px-4"
                            data-bs-dismiss="modal">
                        Close
                    </button>

                </div>


            </div>

        </div>

    </div>

</div>


<?php include 'footer.php'; ?>
