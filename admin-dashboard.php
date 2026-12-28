
<?php
require_once 'admin-session.php';
if (empty($_SESSION['admin_authenticated'])) {
    header('Location: admin-login.php');
    exit;
}
$adminCsrfToken = $_SESSION['admin_csrf_token'];
$adminId = $_SESSION['admin_id'] ?? null;
require_once 'db.php';
$adminProfileStmt = $conn->prepare(
  'SELECT full_name, email, phone FROM admins WHERE admin_id = ? LIMIT 1'
);
if ($adminId) {
  $adminProfileStmt->bind_param('s', $adminId);
  $adminProfileStmt->execute();
  $adminProfile = $adminProfileStmt->get_result()->fetch_assoc();
  $adminProfileStmt->close();
} else {
  $adminProfileStmt->close();
  $adminProfile = null;
}
$adminUser = [
    'adminId' => 'spiceCrustAdmin',
    'username' => $adminProfile['full_name'] ?? ($_SESSION['admin_username'] ?? 'Administrator'),
    'email' => $adminProfile['email'] ?? ($_SESSION['admin_email'] ?? 'admin@gmail.com'),
    'phone' => $adminProfile['phone'] ?? ''
];
include 'header.php';
?>

<style>
  .admin-shell { min-height: calc(100vh - 82px); }
  .admin-sidebar { background: var(--pure-white); border-right: 1px solid var(--border-warm); }
  .admin-sidebar .nav-link { color: var(--medium-brown); border-radius: 12px; font-weight: 600; padding: 0.75rem 1rem; text-align: left; }
  .admin-sidebar .nav-link:hover, .admin-sidebar .nav-link.active { color: var(--primary-orange); background: var(--cream-soft); }
  .admin-content { min-width: 0; }
  .admin-stat-icon { display: grid; place-items: center; width: 46px; height: 46px; border-radius: 14px; color: var(--primary-orange); background: var(--cream-soft); font-size: 1.25rem; }
  .admin-food-thumb { width: 54px; height: 46px; object-fit: cover; border-radius: 10px; background: var(--cream-soft); }
  .admin-section[hidden] { display: none !important; }

  @media (max-width: 991.98px) {
    .admin-sidebar { border-right: 0; border-bottom: 1px solid var(--border-warm); }
  }
</style>

<!-- Admin Navigation -->
<nav class="navbar navbar-custom sticky-top">
  <div class="container-fluid px-3 px-lg-4">
    <a class="navbar-brand" href="admin-dashboard.php">
      <img src="images/brand-logo.svg" alt="Spice &amp; Crust Logo" class="brand-logo-img">
      <span>
        <span class="fs-5 d-block lh-1">Spice &amp; Crust</span>
        <span class="brand-subtext">Admin Dashboard</span>
      </span>
    </a>

    <button class="navbar-toggler border-0 shadow-none d-lg-none"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#adminSidebarNav"
      aria-controls="adminSidebarNav"
      aria-expanded="false"
      aria-label="Toggle admin navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="d-none d-lg-flex align-items-center gap-2 text-muted small">
      <i class="bi bi-person-circle fs-5 text-warning"></i>
      <span id="adminHeaderName">Administrator</span>
    </div>
  </div>
</nav>

<div id="adminAccessError" class="container pt-4 d-none" role="alert"></div>

<div class="container-fluid admin-shell">
  <div class="row min-vh-100">

    <!-- Sidebar -->
    <aside class="col-lg-3 col-xl-2 admin-sidebar px-3 px-lg-3 py-3">
      <div class="collapse d-lg-block" id="adminSidebarNav">

        <div class="small text-uppercase fw-bold text-muted px-3 pt-2 pb-3">
          Administration
        </div>

        <nav class="nav nav-pills flex-column gap-1" aria-label="Admin sections">

          <button type="button" class="nav-link active" data-section="dashboard">
            <i class="bi bi-speedometer2 me-2"></i>Dashboard
          </button>

          <button type="button" class="nav-link" data-section="menu">
            <i class="bi bi-grid me-2"></i>Menu Management
          </button>

          <button type="button" class="nav-link" data-section="customers">
            <i class="bi bi-people me-2"></i>Members / Customers
          </button>

          <button type="button" class="nav-link" data-section="orders">
            <i class="bi bi-receipt me-2"></i>Orders Management
          </button>

          <button type="button" class="nav-link" data-section="order-items">
            <i class="bi bi-list-ul me-2"></i>Order Items
          </button>

          <button type="button" class="nav-link" data-section="profile">
            <i class="bi bi-person-gear me-2"></i>Admin Profile
          </button>

          <a href="logout.php" class="nav-link text-danger mt-3" id="adminLogoutButton">
            <i class="bi bi-box-arrow-right me-2"></i>Logout
          </a>

        </nav>

        <div class="surface-card p-3 mt-4 small text-muted">
          <i class="bi bi-shield-check text-warning me-1"></i>
          Live restaurant data is connected to MySQL.
        </div>

      </div>
    </aside>

    <!-- Main Dashboard Content -->
    <main class="col-lg-9 col-xl-10 admin-content p-3 p-md-4 p-xl-5">

      <!-- Dashboard Section -->
      <section class="admin-section" data-panel="dashboard">

        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
          <div>
            <span class="section-eyebrow">Overview</span>
            <h1 class="h2 fw-bold mb-1">Restaurant Dashboard</h1>
            <p class="text-muted mb-0">A quick look at your menu and order activity.</p>
          </div>

          <span class="small text-muted">
            <i class="bi bi-calendar3 me-1"></i>
            <span id="dashboardDate"></span>
          </span>
        </div>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3 mb-4">

          <div class="col">
            <div class="surface-card p-3 p-lg-4 h-100 d-flex align-items-center gap-3">
              <span class="admin-stat-icon"><i class="bi bi-grid"></i></span>
              <div>
                <small class="text-muted d-block">Total Menu Items</small>
                <strong class="fs-3" id="totalMenuItems">0</strong>
              </div>
            </div>
          </div>

          <div class="col">
            <div class="surface-card p-3 p-lg-4 h-100 d-flex align-items-center gap-3">
              <span class="admin-stat-icon"><i class="bi bi-receipt"></i></span>
              <div>
                <small class="text-muted d-block">Total Orders</small>
                <strong class="fs-3" id="totalOrders">0</strong>
              </div>
            </div>
          </div>

          <div class="col">
            <div class="surface-card p-3 p-lg-4 h-100 d-flex align-items-center gap-3">
              <span class="admin-stat-icon"><i class="bi bi-people"></i></span>
              <div>
                <small class="text-muted d-block">Total Customers</small>
                <strong class="fs-3" id="totalCustomers">0</strong>
              </div>
            </div>
          </div>

          <div class="col">
            <div class="surface-card p-3 p-lg-4 h-100 d-flex align-items-center gap-3">
              <span class="admin-stat-icon"><i class="bi bi-hourglass-split"></i></span>
              <div>
                <small class="text-muted d-block">Pending Orders</small>
                <strong class="fs-3" id="pendingOrders">0</strong>
              </div>
            </div>
          </div>

        </div>

        <div class="d-flex justify-content-between align-items-center gap-3 mb-3">
          <h2 class="h4 fw-bold mb-0">Recent Orders</h2>
          <button class="btn btn-outline-brand btn-sm" type="button" data-section="orders">
            All orders <i class="bi bi-arrow-right ms-1"></i>
          </button>
        </div>

        <div class="table-custom-wrapper">
          <div class="table-responsive">
            <table class="table table-hover table-custom mb-0">
              <thead>
                <tr>
                  <th>Order ID</th>
                  <th>Customer</th>
                  <th>Items</th>
                  <th>Date</th>
                  <th>Total</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody id="recentOrdersBody"></tbody>
            </table>
          </div>
          <p id="recentOrdersEmpty" class="text-muted text-center p-4 mb-0 d-none">
            There are no orders yet.
          </p>
        </div>

      </section>

      <!-- Menu Management Section -->
      <section class="admin-section" data-panel="menu" hidden>

        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
          <div>
            <span class="section-eyebrow">Catalog</span>
            <h1 class="h2 fw-bold mb-1">Menu Management</h1>
            <p class="text-muted mb-0">Add, edit and manage food availability.</p>
          </div>

          <button type="button" class="btn btn-brand" id="addMenuItemButton">
            <i class="bi bi-plus-lg me-2"></i>Add Food Item
          </button>
        </div>

        <div class="surface-card p-3 mb-3">
          <label for="menuSearch" class="form-label fw-semibold">Search menu</label>
          <input id="menuSearch" type="search" class="form-control"
            placeholder="Search by item, category, price or availability">
        </div>

        <div class="table-custom-wrapper">
          <div class="table-responsive">
            <table class="table table-hover table-custom admin-menu-table mb-0">
              <colgroup>
                <col class="admin-menu-image-column">
                <col class="admin-menu-id-column">
                <col class="admin-menu-name-column">
                <col class="admin-menu-category-column">
                <col class="admin-menu-price-column">
                <col class="admin-menu-availability-column">
                <col class="admin-menu-created-column">
                <col class="admin-menu-actions-column">
                
              </colgroup>
              <thead>
                <tr>
                  <th scope="col">IMAGE</th>
                  <th scope="col">ITEM ID</th>
                  <th scope="col"><button type="button" class="admin-sort-button" data-sort-module="menu" data-sort="item_name">FOOD NAME</button></th>
                  <th scope="col"><button type="button" class="admin-sort-button" data-sort-module="menu" data-sort="category">CATEGORY</button></th>
                  <th scope="col"><button type="button" class="admin-sort-button" data-sort-module="menu" data-sort="price">PRICE (₹)</button></th>
                  <th scope="col"><button type="button" class="admin-sort-button" data-sort-module="menu" data-sort="is_available">AVAILABILITY</button></th>
                  
                  <th scope="col" class="text-center">ACTIONS</th>
                  <th scope="col"><button type="button" class="admin-sort-button" data-sort-module="menu" data-sort="created_at">CREATED DATE</button></th>
                  <th
                </tr>
              </thead>
              <tbody id="menuItemsBody"></tbody>
            </table>
          </div>

          <p id="menuItemsEmpty" class="text-muted text-center p-4 mb-0 d-none">
            No food items found.
          </p>
          <div class="admin-pagination" id="menuPagination"></div>
        </div>

      </section>

      <!-- Customers Section -->
      <section class="admin-section" data-panel="customers" hidden>

        <div class="mb-4">
          <span class="section-eyebrow">People</span>
          <h1 class="h2 fw-bold mb-1">Members / Customers</h1>
          <p class="text-muted mb-0">Browse customer account details.</p>
        </div>

        <div class="surface-card p-3 mb-3">
          <label for="customerSearch" class="form-label fw-semibold">Search customers</label>
          <div class="input-group">
            <span class="input-group-text bg-white">
              <i class="bi bi-search text-warning"></i>
            </span>
            <input id="customerSearch" type="search" class="form-control"
              placeholder="Search by customer ID, name, email or phone">
          </div>
        </div>

        <div class="table-custom-wrapper">
          <div class="table-responsive">
            <table class="table table-hover table-custom mb-0">
              <thead>
                <tr>
                  <th><button type="button" class="admin-sort-button" data-sort-module="customers" data-sort="customer_number">Customer Number</button></th>
                  <th><button type="button" class="admin-sort-button" data-sort-module="customers" data-sort="customer_id">Customer ID</button></th>
                  <th><button type="button" class="admin-sort-button" data-sort-module="customers" data-sort="full_name">Name</button></th>
                  <th><button type="button" class="admin-sort-button" data-sort-module="customers" data-sort="email">Email</button></th>
                  <th>Phone</th>
                  <th><button type="button" class="admin-sort-button" data-sort-module="customers" data-sort="created_at">Registered</button></th>
                  <th class="text-end">Actions</th>
                </tr>
              </thead>
              <tbody id="customersBody"></tbody>
            </table>
          </div>

          <p id="customersEmpty" class="text-muted text-center p-4 mb-0 d-none">
            No matching customers found.
          </p>
          <div class="admin-pagination" id="customersPagination"></div>
        </div>

      </section>

      <!-- Orders Management Section -->
      <section class="admin-section" data-panel="orders" hidden>

        <div class="mb-4">
          <span class="section-eyebrow">Fulfilment</span>
          <h1 class="h2 fw-bold mb-1">Orders Management</h1>
          <p class="text-muted mb-0">Review customer orders and update their status.</p>
        </div>

        <div class="surface-card p-3 mb-3">
          <label for="ordersSearch" class="form-label fw-semibold">Search orders</label>
          <input id="ordersSearch" type="search" class="form-control"
            placeholder="Search by order/customer ID, name, status or date">
        </div>

        <div class="table-custom-wrapper">
          <div class="table-responsive">
            <table class="table table-hover table-custom mb-0">
              <thead>
                <tr>
                  <th><button type="button" class="admin-sort-button" data-sort-module="orders" data-sort="order_id">Order ID</button></th>
                  <th><button type="button" class="admin-sort-button" data-sort-module="orders" data-sort="customer_id">Customer ID</button></th>
                  <th><button type="button" class="admin-sort-button" data-sort-module="orders" data-sort="customer_name">Customer</button></th>
                  <th><button type="button" class="admin-sort-button" data-sort-module="orders" data-sort="created_at">Date</button></th>
                  <th><button type="button" class="admin-sort-button" data-sort-module="orders" data-sort="grand_total">Total Amount</button></th>
                  <th><button type="button" class="admin-sort-button" data-sort-module="orders" data-sort="order_status">Status</button></th>
                  <th>Payment</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody id="ordersBody"></tbody>
            </table>
          </div>

          <p id="ordersEmpty" class="text-muted text-center p-4 mb-0 d-none">
            There are no orders yet.
          </p>
          <div class="admin-pagination" id="ordersPagination"></div>
        </div>

      </section>

      <!-- Order Items Section -->
      <section class="admin-section" data-panel="order-items" hidden>

        <div class="mb-4">
          <span class="section-eyebrow">Order details</span>
          <h1 class="h2 fw-bold mb-1">Order Items</h1>
          <p class="text-muted mb-0">Individual food items included in each order.</p>
        </div>

        <div class="surface-card p-3 mb-3">
          <label for="orderItemsSearch" class="form-label fw-semibold">Search order items</label>
          <input id="orderItemsSearch" type="search" class="form-control"
            placeholder="Search by order ID, item ID or item name">
        </div>

        <div class="table-custom-wrapper">
          <div class="table-responsive">
            <table class="table table-hover table-custom mb-0">
              <thead>
                <tr>
                  <th><button type="button" class="admin-sort-button" data-sort-module="order-items" data-sort="order_id">Order ID</button></th>
                  <th><button type="button" class="admin-sort-button" data-sort-module="order-items" data-sort="item_id">Item ID</button></th>
                  <th><button type="button" class="admin-sort-button" data-sort-module="order-items" data-sort="item_name">Food Name</button></th>
                  <th>Customer</th>
                  <th><button type="button" class="admin-sort-button" data-sort-module="order-items" data-sort="unit_price">Unit Price</button></th>
                  <th><button type="button" class="admin-sort-button" data-sort-module="order-items" data-sort="quantity">Quantity</button></th>
                  <th><button type="button" class="admin-sort-button" data-sort-module="order-items" data-sort="line_total">Line Total</button></th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody id="orderItemsBody"></tbody>
            </table>
          </div>

          <p id="orderItemsEmpty" class="text-muted text-center p-4 mb-0 d-none">
            No order items to display.
          </p>
          <div class="admin-pagination" id="orderItemsPagination"></div>
        </div>

      </section>

      <!-- Admin Profile Section -->
      <section class="admin-section" data-panel="profile" hidden>

        <div class="mb-4">
          <span class="section-eyebrow">Account</span>
          <h1 class="h2 fw-bold mb-1">Admin Profile</h1>
          <p class="text-muted mb-0">Update the administrator name, email, phone and password stored in MySQL.</p>
        </div>

        <div class="surface-card p-4 p-md-5" style="max-width: 680px">

          <div id="profileSavedMessage" class="alert alert-success d-none" role="status">
            Profile updated.
          </div>

          <form id="adminProfileForm">

            <div class="mb-3">
              <label for="adminUsername" class="form-label fw-semibold">Admin username</label>
              <input id="adminUsername" name="username" class="form-control"
                autocomplete="username" required maxlength="80">
            </div>

            <div class="mb-4">
              <label for="adminEmail" class="form-label fw-semibold">Email address</label>
              <input id="adminEmail" name="email" type="email" class="form-control"
                autocomplete="email" required maxlength="160">
            </div>

            <div class="mb-4">
              <label for="adminPhone" class="form-label fw-semibold">Phone number</label>
              <input id="adminPhone" name="phone" class="form-control"
                autocomplete="tel" maxlength="15">
            </div>

            <div class="mb-3">
              <label for="adminNewPassword" class="form-label fw-semibold">New password</label>
              <div class="password-input-wrap">
                <input id="adminNewPassword" name="new_password" type="password" class="form-control"
                  autocomplete="new-password" minlength="8">
                <button type="button" class="password-toggle-btn" data-password-toggle aria-label="Show password" aria-controls="adminNewPassword" aria-pressed="false" title="Show password">
                  <i class="bi bi-eye" aria-hidden="true"></i>
                </button>
              </div>
            </div>

            <div class="mb-4">
              <label for="adminNewPasswordConfirm" class="form-label fw-semibold">Confirm new password</label>
              <div class="password-input-wrap">
                <input id="adminNewPasswordConfirm" name="new_password_confirm" type="password" class="form-control"
                  autocomplete="new-password" minlength="8">
                <button type="button" class="password-toggle-btn" data-password-toggle aria-label="Show password" aria-controls="adminNewPasswordConfirm" aria-pressed="false" title="Show password">
                  <i class="bi bi-eye" aria-hidden="true"></i>
                </button>
              </div>
            </div>

            <button type="submit" class="btn btn-brand">
              <i class="bi bi-check2 me-2"></i>Save Profile
            </button>

          </form>
        </div>

      </section>

    </main>
  </div>
</div>

<!-- Add/Edit Menu Item Modal -->
<div class="modal fade" id="menuItemModal" tabindex="-1"
  aria-labelledby="menuItemModalTitle" aria-hidden="true">

  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content surface-card border-0">

      <form id="menuItemForm" enctype="multipart/form-data">

        <div class="modal-header border-bottom-0 pb-0">
          <div>
            <span class="section-eyebrow">Menu catalog</span>
            <h2 class="modal-title h4 fw-bold" id="menuItemModalTitle">Add Food Item</h2>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body pt-3">

          <input type="hidden" id="menuItemId">

          <div class="mb-3">
            <label for="menuItemName" class="form-label fw-semibold">Food name</label>
            <input id="menuItemName" class="form-control" required maxlength="120">
          </div>

          <div class="mb-3">
            <label for="menuItemDescription" class="form-label fw-semibold">Description</label>
            <textarea id="menuItemDescription" class="form-control" rows="3" maxlength="2000"></textarea>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-sm-6">
              <label for="menuItemCategory" class="form-label fw-semibold">Category</label>
              <input id="menuItemCategory" class="form-control" required maxlength="60"
                placeholder="e.g. Pizza">
            </div>

            <div class="col-sm-6">
              <label for="menuItemPrice" class="form-label fw-semibold">Price (₹)</label>
              <input id="menuItemPrice" type="number" class="form-control"
                min="0.01" step="0.01" required>
            </div>
          </div>

          <div id="menuItemImagePreviewWrapper" class="admin-menu-image-preview-wrapper mb-3 d-none">
            <span id="menuItemImagePreviewLabel" class="form-label fw-semibold d-block">Current Image</span>
            <img id="menuItemImagePreview" class="admin-menu-image-preview" alt="Current food image">
          </div>

          <div class="mb-3">
            <label for="menuItemImageFile" class="form-label fw-semibold">Food image</label>
            <input id="menuItemImageFile" name="image_file" type="file"
              class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
            <small class="form-text text-muted">JPG, JPEG, PNG, or WEBP; maximum 5 MB.</small>
          </div>

          <div class="form-check">
            <input id="menuItemAvailable" class="form-check-input" type="checkbox" checked>
            <label class="form-check-label" for="menuItemAvailable">
              Available to order
            </label>
          </div>

        </div>

        <div class="modal-footer border-top-0">
          <button type="button" class="btn btn-cream" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-brand">Save Food Item</button>
        </div>

      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="recordDetailsModal" tabindex="-1"
  aria-labelledby="recordDetailsTitle" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content surface-card border-0">
      <div class="modal-header border-bottom-0">
        <h2 class="modal-title h4 fw-bold" id="recordDetailsTitle">Record Details</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="recordDetailsBody"></div>
    </div>
  </div>
</div>

<div class="modal fade" id="customerEditModal" tabindex="-1"
  aria-labelledby="customerEditTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content surface-card border-0">
      <form id="customerEditForm">
        <div class="modal-header border-bottom-0">
          <h2 class="modal-title h4 fw-bold" id="customerEditTitle">Edit Customer</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="editCustomerId">
          <p class="small text-muted">Customer ID and Customer Number cannot be changed.</p>
          <div class="mb-3">
            <label for="editCustomerName" class="form-label fw-semibold">Full name</label>
            <input id="editCustomerName" class="form-control" maxlength="100" required>
          </div>
          <div class="mb-3">
            <label for="editCustomerEmail" class="form-label fw-semibold">Email</label>
            <input id="editCustomerEmail" type="email" class="form-control" maxlength="150" required>
          </div>
          <div>
            <label for="editCustomerPhone" class="form-label fw-semibold">Phone</label>
            <input id="editCustomerPhone" class="form-control" maxlength="15" required>
          </div>
        </div>
        <div class="modal-footer border-top-0">
          <button type="button" class="btn btn-cream" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-brand">Save Customer</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="orderEditModal" tabindex="-1"
  aria-labelledby="orderEditTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content surface-card border-0">
      <form id="orderEditForm">
        <div class="modal-header border-bottom-0">
          <h2 class="modal-title h4 fw-bold" id="orderEditTitle">Edit Order Details</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="editOrderId">
          <p class="small text-muted">Permanent IDs, payment records and financial totals are read-only.</p>
          <div class="mb-3">
            <label for="editOrderCustomerName" class="form-label fw-semibold">Customer name</label>
            <input id="editOrderCustomerName" class="form-control" maxlength="100" required>
          </div>
          <div class="mb-3">
            <label for="editOrderCustomerPhone" class="form-label fw-semibold">Phone</label>
            <input id="editOrderCustomerPhone" class="form-control" maxlength="15" required>
          </div>
          <div class="mb-3">
            <label for="editOrderAddress" class="form-label fw-semibold">Delivery address</label>
            <textarea id="editOrderAddress" class="form-control" rows="3" maxlength="500" required></textarea>
          </div>
          <div>
            <label for="editOrderStatus" class="form-label fw-semibold">Order status</label>
            <select id="editOrderStatus" class="form-select" required>
              <option>Pending</option>
              <option>Confirmed</option>
              <option>Preparing</option>
              <option>Delivered</option>
              <option>Cancelled</option>
            </select>
          </div>
        </div>
        <div class="modal-footer border-top-0">
          <button type="button" class="btn btn-cream" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-brand">Save Order</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Dashboard JavaScript -->
<script>
window.ADMIN_CSRF_TOKEN = <?= json_encode($adminCsrfToken) ?>;
window.ADMIN_USER = <?= json_encode($adminUser) ?>;

(() => {
  const SESSION_KEY = "spiceCrustAdminSession";
  const PROFILE_KEY = "spiceCrustAdminProfile";
  const SERVER_ADMIN_PROFILE = <?= json_encode($adminUser, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

  const STATUSES = ["Pending", "Confirmed", "Preparing", "Delivered", "Cancelled"];
  const fallbackImage = "images/food-fallback.svg";
  const sections = ["dashboard", "menu", "customers", "orders", "order-items", "profile"];

  const listStates = {
    menu: { page: 1, pageSize: 10, search: "", sort: "item_name", direction: "asc", total: 0, totalPages: 1 },
    customers: { page: 1, pageSize: 10, search: "", sort: "created_at", direction: "desc", total: 0, totalPages: 1 },
    orders: { page: 1, pageSize: 10, search: "", sort: "created_at", direction: "desc", total: 0, totalPages: 1 },
    "order-items": { page: 1, pageSize: 10, search: "", sort: "order_id", direction: "desc", total: 0, totalPages: 1 }
  };
  const searchTimers = {};
  let menuItems = [];
  let orders = [];
  let customers = [];
  let orderItems = [];
  let recentOrders = [];
  let dashboardSummary = {};
  let menuModal;
  let detailsModal;
  let customerEditModal;
  let orderEditModal;
  let menuImagePreviewObjectUrl = null;
  let currentMenuImageSource = "";

  const byId = (id) => document.getElementById(id);

  const escapeHtml = (value) => String(value == null ? "" : value).replace(/[&<>"']/g, (character) => ({
    "&": "&amp;",
    "<": "&lt;",
    ">": "&gt;",
    '"': "&quot;",
    "'": "&#39;"
  })[character]);

  const money = (value) => `₹${Number(value || 0).toFixed(2)}`;

  async function adminFetch(url, options = {}) {
    const headers = new Headers(options.headers || {});
    const method = String(options.method || "GET").toUpperCase();
    if (method !== "GET" && method !== "HEAD") {
      headers.set("X-CSRF-Token", window.ADMIN_CSRF_TOKEN || "");
    }

    return fetch(url, {
      ...options,
      headers,
      credentials: "same-origin"
    });
  }

  const statusBadge = (status) => {
    const valid = STATUSES.includes(status) ? status : "Pending";

    const classes = {
      Pending: "status-pending",
      Confirmed: "status-confirmed",
      Preparing: "status-preparing",
      Delivered: "status-delivered",
      Cancelled: "status-cancelled"
    };

    return `<span class="status-badge ${classes[valid]}">${valid}</span>`;
  };

  const showError = (error) => {
    const alert = byId("adminAccessError");

    alert.className = "container pt-4";
    alert.innerHTML = `
      <div class="alert alert-danger rounded-4" role="alert">
        Dashboard data could not be loaded:
        ${escapeHtml(error.message || "Unknown error")}.
        Please check your database connection and reload the page.
      </div>`;

    console.error("Admin dashboard error:", error);
  };

  const setEmpty = (id, isEmpty) => {
    byId(id).classList.toggle("d-none", !isEmpty);
  };

  const formatDate = (value) => {
    if (!value) return "—";

    const date = new Date(String(value).replace(" ", "T"));

    if (Number.isNaN(date.getTime())) {
      return String(value);
    }

    return new Intl.DateTimeFormat(undefined, {
      dateStyle: "medium"
    }).format(date);
  };

  const safeImage = (image) => {
    const value = String(image || "").trim();

    return /^(https?:\/\/|\/|\.\/|images\/|uploads\/)/i.test(value)
      ? value
      : fallbackImage;
  };

  function revokeMenuImagePreviewObjectUrl() {
    if (menuImagePreviewObjectUrl) {
      URL.revokeObjectURL(menuImagePreviewObjectUrl);
      menuImagePreviewObjectUrl = null;
    }
  }

  function showMenuImagePreview(source, label) {
    const wrapper = byId("menuItemImagePreviewWrapper");
    const image = byId("menuItemImagePreview");

    if (!source) {
      wrapper.classList.add("d-none");
      image.removeAttribute("src");
      return;
    }

    byId("menuItemImagePreviewLabel").textContent = label;
    image.alt = label;
    image.onerror = () => {
      image.onerror = null;
      image.src = fallbackImage;
      image.alt = "Food image unavailable";
    };
    image.src = source;
    wrapper.classList.remove("d-none");
  }

  function previewSelectedMenuImage() {
    const file = byId("menuItemImageFile").files[0];
    if (!file) {
      revokeMenuImagePreviewObjectUrl();
      showMenuImagePreview(currentMenuImageSource, "Current Image");
      return;
    }

    revokeMenuImagePreviewObjectUrl();
    menuImagePreviewObjectUrl = URL.createObjectURL(file);
    showMenuImagePreview(menuImagePreviewObjectUrl, "New Image Preview");
  }

  function showSection(sectionName) {
    if (!sections.includes(sectionName)) return;

    document.querySelectorAll("[data-panel]").forEach((panel) => {
      panel.hidden = panel.dataset.panel !== sectionName;
    });

    document.querySelectorAll(".admin-sidebar [data-section]").forEach((button) => {
      button.classList.toggle("active", button.dataset.section === sectionName);
    });

    const mobileNav = byId("adminSidebarNav");

    if (window.innerWidth < 992 && mobileNav.classList.contains("show")) {
      bootstrap.Collapse.getOrCreateInstance(mobileNav).hide();
    }
  }

  async function loadListModule(module) {
    const state = listStates[module];
    const params = new URLSearchParams({
      module,
      page: String(state.page),
      search: state.search,
      sort: state.sort,
      direction: state.direction
    });
    const response = await adminFetch(`admin-list-data.php?${params.toString()}`, {
      cache: "no-store"
    });
    const data = await response.json();
    if (!response.ok || !data.success) {
      throw new Error(data.message || `Could not load ${module}.`);
    }

    state.page = Number(data.page);
    state.pageSize = Number(data.pageSize);
    state.total = Number(data.total);
    state.totalPages = Number(data.totalPages);

    if (module === "menu") {
      menuItems = data.records.map((item) => ({
        id: String(item.item_id),
        name: item.item_name,
        description: item.description || "",
        category: item.category || "",
        price: Number(item.price),
        image: item.image || "",
        available: Boolean(Number(item.is_available)),
        createdAt: item.created_at
      }));
      renderMenu();
    } else if (module === "customers") {
      customers = data.records.map((customer) => ({
        accountId: customer.customer_id,
        customerNumber: Number(customer.customer_number),
        name: customer.full_name,
        email: customer.email,
        phone: customer.phone,
        address: customer.address || "",
        createdAt: customer.created_at
      }));
      renderCustomers();
    } else if (module === "orders") {
      orders = data.records.map((order) => ({
        databaseId: String(order.order_id),
        orderId: String(order.order_id),
        customerId: order.customer_id || "",
        customerName: order.customer_name,
        customerEmail: order.customer_email,
        customerPhone: order.customer_phone,
        address: order.delivery_address,
        totalAmount: Number(order.grand_total),
        status: order.order_status || "Pending",
        paymentStatus: order.payment_status || "Unpaid",
        orderDate: order.created_at
      }));
      renderOrders();
    } else {
      orderItems = data.records.map((item) => ({
        recordId: Number(item.order_item_id),
        orderId: String(item.order_id),
        customerId: item.customer_id || "",
        customerName: item.customer_name || "",
        customerEmail: item.customer_email || "",
        itemId: String(item.item_id),
        name: item.item_name,
        quantity: Number(item.quantity),
        price: Number(item.unit_price),
        subtotal: Number(item.line_total)
      }));
      renderOrderItems();
    }

    renderPagination(module);
  }

  async function loadMenuItems() {
    await loadListModule("menu");
  }

  async function loadDashboardSummary() {
    const response = await adminFetch("admin-dashboard-data.php", {
      cache: "no-store"
    });
    const data = await response.json();
    if (!response.ok || !data.success) {
      throw new Error(data.message || "Dashboard data could not be loaded.");
    }

    dashboardSummary = data.summary;
    recentOrders = data.recentOrders || [];
    renderDashboard();
  }

  async function loadDatabaseRecords() {
    await Promise.all([
      loadDashboardSummary(),
      loadListModule("customers"),
      loadListModule("orders"),
      loadListModule("order-items")
    ]);
  }

  function renderDashboard() {
    byId("totalMenuItems").textContent = String(dashboardSummary.totalMenuItems || 0);
    byId("totalOrders").textContent = String(dashboardSummary.totalOrders || 0);
    byId("totalCustomers").textContent = String(dashboardSummary.totalCustomers || 0);
    byId("pendingOrders").textContent = String(dashboardSummary.pendingOrders || 0);

    byId("recentOrdersBody").innerHTML = recentOrders.map((order) => `
      <tr>
        <td class="fw-bold">${escapeHtml(order.order_id)}</td>
        <td>${escapeHtml(order.customer_name || "Guest")}</td>
        <td>${escapeHtml(order.items || "—")}</td>
        <td>${escapeHtml(formatDate(order.created_at))}</td>
        <td class="fw-bold">${money(order.grand_total)}</td>
        <td>${statusBadge(order.order_status)}</td>
      </tr>
    `).join("");

    setEmpty("recentOrdersEmpty", recentOrders.length === 0);
  }

  function renderPagination(module) {
    const state = listStates[module];
    const targetId = module === "order-items" ? "orderItemsPagination" : `${module}Pagination`;
    const start = state.total === 0 ? 0 : (state.page - 1) * state.pageSize + 1;
    const end = Math.min(state.page * state.pageSize, state.total);
    const firstPage = Math.max(1, Math.min(state.page - 2, state.totalPages - 4));
    const lastPage = Math.min(state.totalPages, firstPage + 4);
    const pageButtons = [];

    for (let page = firstPage; page <= lastPage; page++) {
      pageButtons.push(`
        <li class="page-item${page === state.page ? " active" : ""}">
          <button type="button" class="page-link" data-page-module="${module}" data-page="${page}"
            ${page === state.page ? 'aria-current="page"' : ""}>${page}</button>
        </li>
      `);
    }

    byId(targetId).innerHTML = `
      <span class="small text-muted">Showing ${start}-${end} of ${state.total} records · Page ${state.page} of ${state.totalPages}</span>
      <nav aria-label="${module} pages">
        <ul class="pagination pagination-sm mb-0">
          <li class="page-item${state.page <= 1 ? " disabled" : ""}">
            <button type="button" class="page-link" data-page-module="${module}" data-page="${state.page - 1}"
              ${state.page <= 1 ? "disabled" : ""}>Previous</button>
          </li>
          ${pageButtons.join("")}
          <li class="page-item${state.page >= state.totalPages ? " disabled" : ""}">
            <button type="button" class="page-link" data-page-module="${module}" data-page="${state.page + 1}"
              ${state.page >= state.totalPages ? "disabled" : ""}>Next</button>
          </li>
        </ul>
      </nav>
    `;

    document.querySelectorAll(`[data-sort-module="${module}"]`).forEach((button) => {
      const active = button.dataset.sort === state.sort;
      const header = button.closest("th");
      button.dataset.sortIndicator = active
        ? (state.direction === "asc" ? " ↑" : " ↓")
        : "";
      if (header) {
        header.setAttribute(
          "aria-sort",
          active ? (state.direction === "asc" ? "ascending" : "descending") : "none"
        );
      }
    });
  }

  function renderMenu() {
    byId("menuItemsBody").innerHTML = menuItems.map((item) => `
      <tr>
        <td class="text-center">
          <img class="admin-food-thumb"
            src="${escapeHtml(safeImage(item.image))}"
            alt="${escapeHtml(item.name)}"
            onerror="this.onerror=null;this.src='${fallbackImage}'">
        </td>
        <td class="fw-bold">${escapeHtml(item.id)}</td>
        <td class="fw-semibold">${escapeHtml(item.name)}</td>
        <td>${escapeHtml(item.category)}</td>
        <td class="fw-bold">${money(item.price)}</td>
        <td>
          <span class="badge rounded-pill ${item.available ? "text-bg-success" : "text-bg-secondary"}">
            ${item.available ? "Available" : "Unavailable"}
          </span>
        </td>
        <td class="text-end text-nowrap">
          <button type="button"
            class="btn btn-sm btn-outline-brand me-1"
            data-edit-item="${escapeHtml(item.id)}"
            aria-label="Edit ${escapeHtml(item.name)}">
            <i class="bi bi-pencil"></i>
          </button>

          <button type="button"
            class="btn btn-sm btn-outline-danger"
            data-delete-item="${escapeHtml(item.id)}"
            aria-label="Delete ${escapeHtml(item.name)}">
            <i class="bi bi-trash"></i>
          </button>
        </td>
        <td>${escapeHtml(formatDate(item.createdAt))}</td>
        
      </tr>
    `).join("");

    setEmpty("menuItemsEmpty", menuItems.length === 0);
  }

  function renderCustomers() {
    byId("customersBody").innerHTML = customers.map((customer) => `
      <tr>
        <td class="fw-semibold">${escapeHtml(customer.customerNumber || "—")}</td>
        <td class="fw-semibold">${escapeHtml(customer.accountId || "—")}</td>
        <td>${escapeHtml(customer.name || "—")}</td>
        <td>${escapeHtml(customer.email || "—")}</td>
        <td>${escapeHtml(customer.phone || "—")}</td>
        <td>${escapeHtml(formatDate(customer.createdAt))}</td>
        <td class="text-end text-nowrap">
          <button type="button" class="btn btn-sm btn-outline-secondary me-1"
            data-view-record="customers" data-record-id="${escapeHtml(customer.accountId)}"
            aria-label="View ${escapeHtml(customer.name)}"><i class="bi bi-eye"></i></button>
          <button type="button" class="btn btn-sm btn-outline-brand me-1"
            data-edit-customer="${escapeHtml(customer.accountId)}"
            aria-label="Edit ${escapeHtml(customer.name)}"><i class="bi bi-pencil"></i></button>
          <button type="button" class="btn btn-sm btn-outline-danger"
            data-delete-customer="${escapeHtml(customer.accountId)}"
            aria-label="Delete ${escapeHtml(customer.name)}"><i class="bi bi-trash"></i></button>
        </td>
      </tr>
    `).join("");

    setEmpty("customersEmpty", customers.length === 0);
  }

  // Update order status in MySQL.
  async function updateOrderStatus(order, newStatus, select) {
    if (!order || !order.databaseId || !STATUSES.includes(newStatus)) {
      return;
    }

    const previousStatus = order.status;
    select.disabled = true;

    try {
      const formData = new FormData();
      formData.append("order_id", String(order.databaseId));
      formData.append("status", newStatus);

      const response = await adminFetch("update-order-status.php", {
        method: "POST",
        body: formData
      });

      const result = await response.json();

      if (!response.ok || !result.success) {
        throw new Error(result.message || "Order status could not be updated.");
      }

      await Promise.all([loadListModule("orders"), loadDashboardSummary()]);
      alert(result.message || "Order status updated successfully.");

    } catch (error) {
      select.value = previousStatus;
      alert(error.message || "Unable to update order status.");
      console.error("Order status update error:", error);

    } finally {
      select.disabled = false;
    }
  }

  function renderOrders() {
    byId("ordersBody").innerHTML = orders.map((order, index) => {
      const status = STATUSES.includes(order.status) ? order.status : "Pending";

      return `
        <tr>
          <td class="fw-bold">${escapeHtml(order.orderId)}</td>
          <td>${escapeHtml(order.customerId || "Guest")}</td>
          <td>${escapeHtml(order.customerName || "Guest")}</td>
          <td>${escapeHtml(formatDate(order.orderDate))}</td>
          <td class="fw-bold">${money(order.totalAmount)}</td>
          <td>
            <select class="form-select form-select-sm admin-order-status"
              data-order-index="${index}"
              aria-label="Status for order ${escapeHtml(order.orderId)}">

              ${STATUSES.map((option) => `
                <option value="${option}"${option === status ? " selected" : ""}>
                  ${option}
                </option>
              `).join("")}

            </select>
          </td>
          <td>${escapeHtml(order.paymentStatus)}</td>
          <td class="text-end text-nowrap">
            <button type="button" class="btn btn-sm btn-outline-secondary me-1"
              data-view-record="orders" data-record-id="${escapeHtml(order.orderId)}"
              aria-label="View order ${escapeHtml(order.orderId)}"><i class="bi bi-eye"></i></button>
            <button type="button" class="btn btn-sm btn-outline-brand me-1"
              data-edit-order="${escapeHtml(order.orderId)}"
              aria-label="Edit order ${escapeHtml(order.orderId)}"><i class="bi bi-pencil"></i></button>
            <button type="button" class="btn btn-sm btn-outline-danger"
              data-delete-order="${escapeHtml(order.orderId)}"
              aria-label="Delete order ${escapeHtml(order.orderId)}"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
      `;
    }).join("");

    setEmpty("ordersEmpty", orders.length === 0);

    byId("ordersBody").querySelectorAll(".admin-order-status").forEach((select) => {
      select.addEventListener("change", () => {
        const index = Number(select.dataset.orderIndex);

        if (!Number.isInteger(index) || !orders[index]) {
          return;
        }

        updateOrderStatus(orders[index], select.value, select);
      });
    });
  }

  function renderOrderItems() {
    byId("orderItemsBody").innerHTML = orderItems.map((item) => `
      <tr>
        <td class="fw-bold">${escapeHtml(item.orderId)}</td>
        <td>${escapeHtml(item.itemId)}</td>
        <td>${escapeHtml(item.name)}</td>
        <td>${escapeHtml(item.customerName || "Guest")}</td>
        <td>${money(item.price)}</td>
        <td>${item.quantity}</td>
        <td class="fw-bold">${money(item.subtotal)}</td>
        <td class="text-end">
          <button type="button" class="btn btn-sm btn-outline-secondary"
            data-view-record="order-items" data-record-id="${escapeHtml(item.recordId)}"
            aria-label="View order item ${escapeHtml(item.recordId)}"><i class="bi bi-eye"></i></button>
        </td>
      </tr>
    `).join("");

    setEmpty("orderItemsEmpty", orderItems.length === 0);
  }

  function renderAll() {
    renderDashboard();
    renderMenu();
    renderCustomers();
    renderOrders();
    renderOrderItems();
  }

  function renderDetails(title, fields, sections = []) {
    const fieldMarkup = fields.map(([label, value]) => `
      <div class="col-sm-6">
        <dt class="small text-muted">${escapeHtml(label)}</dt>
        <dd class="mb-3">${escapeHtml(value || "—")}</dd>
      </div>
    `).join("");
    const sectionMarkup = sections.map((section) => `
      <section class="mt-3">
        <h3 class="h6 fw-bold">${escapeHtml(section.title)}</h3>
        ${section.html}
      </section>
    `).join("");

    byId("recordDetailsTitle").textContent = title;
    byId("recordDetailsBody").innerHTML =
      `<dl class="row mb-0">${fieldMarkup}</dl>${sectionMarkup}`;
    detailsModal.show();
  }

  function renderOrderDetails(order) {
    const itemRows = order.items.map((item) => `
      <tr>
        <td>${escapeHtml(item.item_name)}</td>
        <td>${Number(item.quantity)}</td>
        <td>${money(item.unit_price)}</td>
        <td>${money(item.line_total)}</td>
      </tr>
    `).join("");
    const paymentRows = order.payments.length
      ? order.payments.map((payment) => `
          <tr>
            <td>${escapeHtml(payment.payment_method)}</td>
            <td>${escapeHtml(payment.payment_status)}</td>
            <td>${money(payment.payment_amount)}</td>
            <td>${escapeHtml(payment.payment_reference || payment.transaction_id || "—")}</td>
            <td>${escapeHtml(formatDate(payment.paid_at || payment.created_at))}</td>
          </tr>
        `).join("")
      : '<tr><td colspan="5" class="text-muted">No payment records.</td></tr>';

    renderDetails(`Order ${order.order_id}`, [
      ["Order ID", order.order_id],
      ["Customer ID", order.customer_id || "Unlinked"],
      ["Customer", order.customer_name],
      ["Email", order.customer_email],
      ["Phone", order.customer_phone],
      ["Delivery Address", order.delivery_address],
      ["Subtotal", money(order.subtotal)],
      ["Delivery Fee", money(order.delivery_fee)],
      ["GST", money(order.gst_amount)],
      ["Platform Fee", money(order.platform_fee)],
      ["Grand Total", money(order.grand_total)],
      ["Order Status", order.order_status],
      ["Created", formatDate(order.created_at)]
    ], [
      {
        title: "Ordered Items",
        html: `<div class="table-responsive"><table class="table table-sm">
          <thead><tr><th>Item</th><th>Qty</th><th>Unit Price</th><th>Line Total</th></tr></thead>
          <tbody>${itemRows || '<tr><td colspan="4" class="text-muted">No items.</td></tr>'}</tbody>
        </table></div>`
      },
      {
        title: "Payments",
        html: `<div class="table-responsive"><table class="table table-sm">
          <thead><tr><th>Method</th><th>Status</th><th>Amount</th><th>Reference</th><th>Date</th></tr></thead>
          <tbody>${paymentRows}</tbody>
        </table></div>`
      }
    ]);
  }

  async function viewRecord(module, id) {
    try {
      const params = new URLSearchParams({ module, id: String(id) });
      const response = await adminFetch(`admin-record-data.php?${params.toString()}`, {
        cache: "no-store"
      });
      const data = await response.json();
      if (!response.ok || !data.success) {
        throw new Error(data.message || "Could not load record details.");
      }

      const record = data.record;
      if (module === "menu") {
        renderDetails(`Menu Item #${record.item_id}`, [
          ["Item ID", record.item_id],
          ["Name", record.item_name],
          ["Description", record.description],
          ["Category", record.category],
          ["Price", money(record.price)],
          ["Availability", Number(record.is_available) ? "Available" : "Unavailable"],
          ["Created", formatDate(record.created_at)]
        ], [{
          title: "Image",
          html: `<img class="img-fluid rounded-3 admin-detail-image"
            src="${escapeHtml(safeImage(record.image))}" alt="${escapeHtml(record.item_name)}">`
        }]);
      } else if (module === "customers") {
        renderDetails(`Customer ${record.customer_id}`, [
          ["Customer Number", record.customer_number],
          ["Customer ID", record.customer_id],
          ["Name", record.full_name],
          ["Email", record.email],
          ["Phone", record.phone],
          ["Registration Date", formatDate(record.created_at)],
          ["Latest Delivery Address", record.address]
        ]);
      } else if (module === "orders") {
        renderOrderDetails(record);
      } else {
        renderDetails(`Order Item #${record.order_item_id}`, [
          ["Order ID", record.order_id],
          ["Item ID", record.item_id],
          ["Item Name", record.item_name],
          ["Unit Price", money(record.unit_price)],
          ["Quantity", record.quantity],
          ["Line Total", money(record.line_total)],
          ["Customer ID", record.customer_id || "Unlinked"],
          ["Customer", record.customer_name],
          ["Customer Email", record.customer_email],
          ["Customer Phone", record.customer_phone],
          ["Delivery Address", record.delivery_address],
          ["Order Status", record.order_status]
        ]);
      }
    } catch (error) {
      alert(error.message || "Unable to load record details.");
      console.error("Admin record view error:", error);
    }
  }

  function openCustomerEdit(customerId) {
    const customer = customers.find((entry) => entry.accountId === customerId);
    if (!customer) return;

    byId("editCustomerId").value = customer.accountId;
    byId("editCustomerName").value = customer.name;
    byId("editCustomerEmail").value = customer.email;
    byId("editCustomerPhone").value = customer.phone;
    customerEditModal.show();
  }

  function openOrderEdit(orderId) {
    const order = orders.find((entry) => entry.orderId === orderId);
    if (!order) return;

    byId("editOrderId").value = order.orderId;
    byId("editOrderCustomerName").value = order.customerName;
    byId("editOrderCustomerPhone").value = order.customerPhone;
    byId("editOrderAddress").value = order.address;
    byId("editOrderStatus").value = order.status;
    orderEditModal.show();
  }

  async function saveCustomerEdit(event) {
    event.preventDefault();
    const form = event.currentTarget;
    const submit = form.querySelector('[type="submit"]');
    submit.disabled = true;

    try {
      const body = new FormData();
      body.append("customer_id", byId("editCustomerId").value);
      body.append("full_name", byId("editCustomerName").value.trim());
      body.append("email", byId("editCustomerEmail").value.trim());
      body.append("phone", byId("editCustomerPhone").value.trim());
      const response = await adminFetch("update-customer.php", { method: "POST", body });
      const result = await response.json();
      if (!response.ok || !result.success) {
        throw new Error(result.message || "Could not update customer.");
      }
      await loadListModule("customers");
      customerEditModal.hide();
      alert(result.message);
    } catch (error) {
      alert(error.message || "Unable to update customer.");
      console.error("Customer update error:", error);
    } finally {
      submit.disabled = false;
    }
  }

  async function saveOrderEdit(event) {
    event.preventDefault();
    const form = event.currentTarget;
    const submit = form.querySelector('[type="submit"]');
    submit.disabled = true;

    try {
      const body = new FormData();
      body.append("order_id", byId("editOrderId").value);
      body.append("customer_name", byId("editOrderCustomerName").value.trim());
      body.append("customer_phone", byId("editOrderCustomerPhone").value.trim());
      body.append("delivery_address", byId("editOrderAddress").value.trim());
      body.append("order_status", byId("editOrderStatus").value);
      const response = await adminFetch("update-order.php", { method: "POST", body });
      const result = await response.json();
      if (!response.ok || !result.success) {
        throw new Error(result.message || "Could not update order.");
      }
      await Promise.all([loadListModule("orders"), loadDashboardSummary()]);
      orderEditModal.hide();
      alert(result.message);
    } catch (error) {
      alert(error.message || "Unable to update order.");
      console.error("Order update error:", error);
    } finally {
      submit.disabled = false;
    }
  }

  async function deleteRecord(module, id, label) {
    const messages = {
      menu: `Delete menu item "${label}"? Items used in historical orders will be kept and marked unavailable.`,
      customers: `Delete customer ${id}? Existing orders will be retained but disconnected from the customer.`,
      orders: `Delete order ${id}? Its order items and payment records will be deleted by foreign-key cascade. This cannot be undone.`
    };
    if (!window.confirm(messages[module])) return;

    const endpoint = {
      menu: "delete-menu-item.php",
      customers: "delete-customer.php",
      orders: "delete-order.php"
    }[module];
    const key = { menu: "item_id", customers: "customer_id", orders: "order_id" }[module];

    try {
      const body = new FormData();
      body.append(key, String(id));
      const response = await adminFetch(endpoint, { method: "POST", body });
      const result = await response.json();
      if (!response.ok || !result.success) {
        throw new Error(result.message || "Could not delete the record.");
      }

      const reloads = [loadListModule(module), loadDashboardSummary()];
      if (module === "menu") {
        localStorage.setItem("spiceCrustMenuCatalogUpdated", String(Date.now()));
      }
      if (module === "customers") {
        reloads.push(loadListModule("orders"), loadListModule("order-items"));
      } else if (module === "orders") {
        reloads.push(loadListModule("order-items"));
      }
      await Promise.all(reloads);
      alert(result.message);
    } catch (error) {
      alert(error.message || "Unable to delete the record.");
      console.error("Admin delete error:", error);
    }
  }

  function openMenuItem(item) {
    revokeMenuImagePreviewObjectUrl();
    byId("menuItemForm").reset();

    byId("menuItemId").value = item ? String(item.id) : "";
    byId("menuItemName").value = item ? item.name : "";
    byId("menuItemDescription").value = item ? item.description : "";
    byId("menuItemCategory").value = item ? item.category : "";
    byId("menuItemPrice").value = item ? String(item.price) : "";
    byId("menuItemImageFile").value = "";
    byId("menuItemAvailable").checked = item ? Boolean(item.available) : true;
    currentMenuImageSource = item && item.image ? safeImage(item.image) : "";
    showMenuImagePreview(currentMenuImageSource, "Current Image");

    byId("menuItemModalTitle").textContent = item
      ? "Edit Food Item"
      : "Add Food Item";

    menuModal.show();
  }

  // Save a new menu item or update an existing one in MySQL.
  async function saveMenuItem(event) {
    event.preventDefault();

    const submitButton = byId("menuItemForm").querySelector('[type="submit"]');
    submitButton.disabled = true;

    try {
      const idValue = byId("menuItemId").value;
      const imageFile = byId("menuItemImageFile").files[0];
      const allowedExtensions = ["jpg", "jpeg", "png", "webp"];

      const formData = new FormData();

      if (imageFile) {
        const extension = imageFile.name.split(".").pop().toLowerCase();

        if (!allowedExtensions.includes(extension)) {
          throw new Error("Choose a JPG, JPEG, PNG, or WEBP image.");
        }

        if (imageFile.size > 5 * 1024 * 1024) {
          throw new Error("Image size must be 5 MB or less.");
        }
      }

      formData.append("item_id", idValue);
      formData.append("name", byId("menuItemName").value.trim());
      formData.append("description", byId("menuItemDescription").value.trim());
      formData.append("category", byId("menuItemCategory").value.trim());
      formData.append("price", byId("menuItemPrice").value);
      formData.append(
        "available",
        byId("menuItemAvailable").checked ? "1" : "0"
      );

      if (imageFile) {
        formData.append("image_file", imageFile);
      }

      const response = await adminFetch("save-menu-item.php", {
        method: "POST",
        body: formData
      });

      const result = await response.json();

      if (!response.ok || !result.success) {
        throw new Error(result.message || "Could not save food item.");
      }

      await Promise.all([loadMenuItems(), loadDashboardSummary()]);
      localStorage.setItem("spiceCrustMenuCatalogUpdated", String(Date.now()));
      menuModal.hide();

      alert(result.message);

    } catch (error) {
      alert(error.message || "Unable to save food item.");
      console.error("Menu save error:", error);

    } finally {
      submitButton.disabled = false;
    }
  }

  // Delete a menu item through the PHP endpoint.
  async function deleteMenuItem(itemId) {
    const item = menuItems.find(
      (entry) => String(entry.id) === String(itemId)
    );

    if (!item) return;

    await deleteRecord("menu", itemId, item.name);
  }

  async function startDashboard() {
    const session = window.ADMIN_USER;
    localStorage.setItem(SESSION_KEY, JSON.stringify(session));

    try {
      // Menu, customers, orders and order items now load from MySQL.
      await loadMenuItems();
      await loadDatabaseRecords();

      const username = SERVER_ADMIN_PROFILE.username || session.username || "Restaurant Admin";
      const email = SERVER_ADMIN_PROFILE.email || session.email || "admin@spiceandcrust.com";
      const phone = SERVER_ADMIN_PROFILE.phone || "";

      byId("adminHeaderName").textContent = username;
      byId("adminUsername").value = username;
      byId("adminEmail").value = email;
      byId("adminPhone").value = phone;

      byId("dashboardDate").textContent =
        new Intl.DateTimeFormat(undefined, { dateStyle: "long" }).format(new Date());

      menuModal = new bootstrap.Modal(byId("menuItemModal"));
      detailsModal = new bootstrap.Modal(byId("recordDetailsModal"));
      customerEditModal = new bootstrap.Modal(byId("customerEditModal"));
      orderEditModal = new bootstrap.Modal(byId("orderEditModal"));
      byId("menuItemImageFile").addEventListener("change", previewSelectedMenuImage);
      byId("menuItemModal").addEventListener("hidden.bs.modal", () => {
        revokeMenuImagePreviewObjectUrl();
        byId("menuItemImagePreviewWrapper").classList.add("d-none");
        byId("menuItemImagePreview").removeAttribute("src");
      });

      renderAll();

    } catch (error) {
      showError(error);
      return;
    }

    // Sidebar navigation.
    document.querySelectorAll("[data-section]").forEach((button) => {
      button.addEventListener("click", () => showSection(button.dataset.section));
    });

    // Admin logout.
    byId("adminLogoutButton").addEventListener("click", () => {
      localStorage.removeItem(SESSION_KEY);
    });

    // Debounced server-side searches.
    [
      ["menu", "menuSearch"],
      ["customers", "customerSearch"],
      ["orders", "ordersSearch"],
      ["order-items", "orderItemsSearch"]
    ].forEach(([module, inputId]) => {
      byId(inputId).addEventListener("input", () => {
        clearTimeout(searchTimers[module]);
        searchTimers[module] = setTimeout(() => {
          listStates[module].search = byId(inputId).value.trim();
          listStates[module].page = 1;
          loadListModule(module).catch((error) => {
            alert(error.message || "Search failed.");
            console.error("Admin list search error:", error);
          });
        }, 300);
      });
    });

    document.addEventListener("click", (event) => {
      const target = event.target instanceof Element ? event.target : null;
      if (!target) return;

      const pageButton = target.closest("[data-page-module]");
      if (pageButton && !pageButton.disabled) {
        const module = pageButton.dataset.pageModule;
        const page = Number(pageButton.dataset.page);
        if (listStates[module] && Number.isInteger(page) && page > 0) {
          listStates[module].page = page;
          loadListModule(module).catch(showError);
        }
        return;
      }

      const sortButton = target.closest("[data-sort-module]");
      if (sortButton) {
        const module = sortButton.dataset.sortModule;
        const state = listStates[module];
        if (!state) return;
        if (state.sort === sortButton.dataset.sort) {
          state.direction = state.direction === "asc" ? "desc" : "asc";
        } else {
          state.sort = sortButton.dataset.sort;
          state.direction = "asc";
        }
        state.page = 1;
        loadListModule(module).catch(showError);
        return;
      }

      const viewButton = target.closest("[data-view-record]");
      if (viewButton) {
        viewRecord(viewButton.dataset.viewRecord, viewButton.dataset.recordId);
        return;
      }

      const editCustomerButton = target.closest("[data-edit-customer]");
      if (editCustomerButton) {
        openCustomerEdit(editCustomerButton.dataset.editCustomer);
        return;
      }

      const editOrderButton = target.closest("[data-edit-order]");
      if (editOrderButton) {
        openOrderEdit(editOrderButton.dataset.editOrder);
        return;
      }

      const deleteCustomerButton = target.closest("[data-delete-customer]");
      if (deleteCustomerButton) {
        const customer = customers.find(
          (entry) => entry.accountId === deleteCustomerButton.dataset.deleteCustomer
        );
        if (customer) deleteRecord("customers", customer.accountId, customer.name);
        return;
      }

      const deleteOrderButton = target.closest("[data-delete-order]");
      if (deleteOrderButton) {
        deleteRecord("orders", deleteOrderButton.dataset.deleteOrder, "");
      }
    });

    // Add menu item.
    byId("addMenuItemButton").addEventListener("click", () => openMenuItem(null));

    // Edit and delete menu items.
    byId("menuItemsBody").addEventListener("click", (event) => {
      const editButton = event.target.closest("[data-edit-item]");
      const deleteButton = event.target.closest("[data-delete-item]");

      if (editButton) {
        const item = menuItems.find(
          (entry) => String(entry.id) === editButton.dataset.editItem
        );

        if (item) openMenuItem(item);
      }

      if (deleteButton) {
        deleteMenuItem(deleteButton.dataset.deleteItem);
      }
    });

    // Save menu item to MySQL.
    byId("menuItemForm").addEventListener("submit", saveMenuItem);
    byId("customerEditForm").addEventListener("submit", saveCustomerEdit);
    byId("orderEditForm").addEventListener("submit", saveOrderEdit);

    // Save the admin profile and optional password change in MySQL.
    byId("adminProfileForm").addEventListener("submit", async (event) => {
      event.preventDefault();
      const formData = new FormData(byId("adminProfileForm"));
      formData.append("action", "profile");
      formData.append("full_name", byId("adminUsername").value.trim());
      formData.append("new_password", byId("adminNewPassword").value);
      formData.append("new_password_confirm", byId("adminNewPasswordConfirm").value);

      try {
        const response = await fetch("admin-auth-api.php", {
          method: "POST",
          credentials: "same-origin",
          headers: {
            "X-CSRF-Token": <?= json_encode($adminCsrfToken) ?>,
            "Accept": "application/json"
          },
          body: formData
        });
        const result = await response.json();
        if (!response.ok || !result.success) {
          throw new Error(result.message || "Could not update the profile.");
        }
        byId("adminHeaderName").textContent = result.admin.username;
        byId("profileSavedMessage").textContent = "Profile updated.";
        byId("profileSavedMessage").classList.remove("d-none");
        byId("adminNewPassword").value = "";
        byId("adminNewPasswordConfirm").value = "";
      } catch (error) {
        byId("profileSavedMessage").className = "alert alert-danger";
        byId("profileSavedMessage").textContent = error.message;
        byId("profileSavedMessage").classList.remove("d-none");
      }
    });
  }

  document.addEventListener("DOMContentLoaded", startDashboard);

})();

</script>

<?php include 'footer.php'; ?>
