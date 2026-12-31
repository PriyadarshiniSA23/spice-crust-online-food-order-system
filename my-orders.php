<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

if (
  !isset($_SESSION['customer_id'], $_SESSION['customer_email']) ||
  !empty($_SESSION['admin_authenticated'])
) {
  header('Location: login.php?returnTo=my-orders.php&reason=authRequired');
  exit;
}

if (empty($_SESSION['csrf_token'])) {
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$myOrdersCsrfToken = $_SESSION['csrf_token'];
?>

<?php include 'header.php'; ?>
<?php include 'navbar.php'; ?>

<main>
  <!-- Page Banner -->
  <section class="page-banner">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb small mb-2">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">My Orders</li>
        </ol>
      </nav>

      <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
          <h1 class="fw-bold mb-1">Order History &amp; Live Status</h1>
          <p class="mb-0 opacity-75">
            Orders for <strong id="customerProfileName"></strong>
            <span class="mx-1">·</span><span id="customerProfilePhone"></span>
            <span class="mx-1">·</span>Customer ID:
            <strong id="customerProfileId"></strong>
          </p>
        </div>

        <a href="menu.php" class="btn btn-brand align-self-start align-self-md-center" data-new-order-link>
          <i class="bi bi-plus-circle me-2"></i>New Order
        </a>
      </div>
    </div>
  </section>

  <!-- Status Summary Cards -->
  <section class="py-5">
    <div class="container">
      <div class="row row-cols-2 row-cols-lg-4 g-3 mb-4">

        <div class="col">
          <div class="surface-card p-3">
            <small class="text-muted d-block">Pending</small>
            <div class="d-flex align-items-center justify-content-between mt-1">
              <span class="fs-3 fw-bold" id="pendingOrderCount">0</span>
              <span class="status-badge status-pending"><i class="bi bi-hourglass-split"></i>Queue</span>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="surface-card p-3">
            <small class="text-muted d-block">Preparing</small>
            <div class="d-flex align-items-center justify-content-between mt-1">
              <span class="fs-3 fw-bold" id="preparingOrderCount">0</span>
              <span class="status-badge status-preparing"><i class="bi bi-fire"></i>Cooking</span>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="surface-card p-3">
            <small class="text-muted d-block">Delivered</small>
            <div class="d-flex align-items-center justify-content-between mt-1">
              <span class="fs-3 fw-bold" id="deliveredOrderCount">0</span>
              <span class="status-badge status-delivered"><i class="bi bi-check-circle-fill"></i>Done</span>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="surface-card p-3">
            <small class="text-muted d-block">Cancelled</small>
            <div class="d-flex align-items-center justify-content-between mt-1">
              <span class="fs-3 fw-bold" id="cancelledOrderCount">0</span>
              <span class="status-badge status-cancelled"><i class="bi bi-x-circle-fill"></i>Closed</span>
            </div>
          </div>
        </div>

      </div>

      <!-- Filter Buttons -->
      <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
        <h4 class="fw-bold mb-0">Recent Orders</h4>

        <div class="d-flex flex-wrap gap-2">
          <button type="button" class="filter-pill order-status-filter active" data-status="All">All</button>
          <button type="button" class="filter-pill order-status-filter" data-status="Pending">Pending</button>
          <button type="button" class="filter-pill order-status-filter" data-status="Confirmed">Confirmed</button>
          <button type="button" class="filter-pill order-status-filter" data-status="Preparing">Preparing</button>
          <button type="button" class="filter-pill order-status-filter" data-status="Delivered">Delivered</button>
          <button type="button" class="filter-pill order-status-filter" data-status="Cancelled">Cancelled</button>
        </div>
      </div>

      <!-- Orders Table -->
      <div class="table-custom-wrapper">
        <div class="table-responsive">
          <table class="table table-hover table-custom mb-0">
            <thead>
              <tr>
                <th scope="col">Order ID</th>
                <th scope="col">Customer</th>
                <th scope="col">Food Items</th>
                <th scope="col">Order Date</th>
                <th scope="col">Total Amount</th>
                <th scope="col">Order Status</th>
                <th scope="col">Actions</th>
              </tr>
            </thead>
            <tbody id="ordersTableBody"></tbody>
          </table>
        </div>

        <div id="ordersEmptyMsg" class="text-center py-5 d-none">
          <i class="bi bi-inbox fs-2 text-muted d-block mb-2"></i>
          <p class="text-muted mb-0" id="ordersEmptyText">
            You haven't placed any orders yet.
          </p>
        </div>
      </div>

    </div>
  </section>
</main>

<div class="modal fade" id="orderDetailsModal" tabindex="-1" aria-labelledby="orderDetailsTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
    <div class="modal-content order-details-modal">
      <div class="modal-header">
        <div>
          <p class="text-uppercase small text-muted fw-bold mb-1">Spice &amp; Crust Kitchen</p>
          <h2 class="modal-title fs-4 fw-bold" id="orderDetailsTitle">Order details</h2>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="orderDetailsBody">
        <div class="text-center py-5 text-muted">Select an order to view its details.</div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="cancelOrderModal" tabindex="-1" aria-labelledby="cancelOrderTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content order-details-modal">
      <div class="modal-header">
        <h2 class="modal-title fs-5 fw-bold" id="cancelOrderTitle">Cancel order?</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p class="mb-3">Are you sure you want to cancel this order?</p>
        <div id="cancelOrderError" class="alert alert-danger d-none mb-0" role="alert"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-danger" id="confirmOrderCancellation">Confirm Cancellation</button>
      </div>
    </div>
  </div>
</div>

<script>
  window.MY_ORDERS_CSRF_TOKEN = <?= json_encode($myOrdersCsrfToken, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
</script>

<?php include 'footer.php'; ?>
