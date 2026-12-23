
<?php include 'header.php'; ?>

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

          <button type="button" class="nav-link text-danger mt-3" id="adminLogoutButton">
            <i class="bi bi-box-arrow-right me-2"></i>Logout
          </button>

        </nav>

        <div class="surface-card p-3 mt-4 small text-muted">
          <i class="bi bi-shield-check text-warning me-1"></i>
          Frontend demo data is stored in this browser.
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

        <div class="table-custom-wrapper">
          <div class="table-responsive">
            <table class="table table-hover table-custom mb-0">
              <thead>
                <tr>
                  <th>Food</th>
                  <th>Category</th>
                  <th>Price</th>
                  <th>Availability</th>
                  <th class="text-end">Actions</th>
                </tr>
              </thead>
              <tbody id="menuItemsBody"></tbody>
            </table>
          </div>

          <p id="menuItemsEmpty" class="text-muted text-center p-4 mb-0 d-none">
            No food items found.
          </p>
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
              placeholder="Search by name, email or phone">
          </div>
        </div>

        <div class="table-custom-wrapper">
          <div class="table-responsive">
            <table class="table table-hover table-custom mb-0">
              <thead>
                <tr>
                  <th>Customer ID</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Phone</th>
                  <th>Address</th>
                </tr>
              </thead>
              <tbody id="customersBody"></tbody>
            </table>
          </div>

          <p id="customersEmpty" class="text-muted text-center p-4 mb-0 d-none">
            No matching customers found.
          </p>
        </div>

      </section>

      <!-- Orders Management Section -->
      <section class="admin-section" data-panel="orders" hidden>

        <div class="mb-4">
          <span class="section-eyebrow">Fulfilment</span>
          <h1 class="h2 fw-bold mb-1">Orders Management</h1>
          <p class="text-muted mb-0">Review customer orders and update their status.</p>
        </div>

        <div class="table-custom-wrapper">
          <div class="table-responsive">
            <table class="table table-hover table-custom mb-0">
              <thead>
                <tr>
                  <th>Order ID</th>
                  <th>Customer</th>
                  <th>Date</th>
                  <th>Total Amount</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody id="ordersBody"></tbody>
            </table>
          </div>

          <p id="ordersEmpty" class="text-muted text-center p-4 mb-0 d-none">
            There are no orders yet.
          </p>
        </div>

      </section>

      <!-- Order Items Section -->
      <section class="admin-section" data-panel="order-items" hidden>

        <div class="mb-4">
          <span class="section-eyebrow">Order details</span>
          <h1 class="h2 fw-bold mb-1">Order Items</h1>
          <p class="text-muted mb-0">Individual food items included in each order.</p>
        </div>

        <div class="table-custom-wrapper">
          <div class="table-responsive">
            <table class="table table-hover table-custom mb-0">
              <thead>
                <tr>
                  <th>Order ID</th>
                  <th>Food Name</th>
                  <th>Quantity</th>
                  <th>Price</th>
                  <th>Subtotal</th>
                </tr>
              </thead>
              <tbody id="orderItemsBody"></tbody>
            </table>
          </div>

          <p id="orderItemsEmpty" class="text-muted text-center p-4 mb-0 d-none">
            No order items to display.
          </p>
        </div>

      </section>

      <!-- Admin Profile Section -->
      <section class="admin-section" data-panel="profile" hidden>

        <div class="mb-4">
          <span class="section-eyebrow">Account</span>
          <h1 class="h2 fw-bold mb-1">Admin Profile</h1>
          <p class="text-muted mb-0">Update the name and email shown in this demo profile.</p>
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

      <form id="menuItemForm">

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

          <div class="mb-3">
            <label for="menuItemImage" class="form-label fw-semibold">Image URL or path</label>
            <input id="menuItemImage" type="text" class="form-control"
              placeholder="https://... or images/food.jpg">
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

<!-- Dashboard JavaScript -->
<script>
(() => {
  const SESSION_KEY = "spiceCrustAdminSession";
  const MENU_KEY = "spiceCrustAdminMenu";
  const PROFILE_KEY = "spiceCrustAdminProfile";
  const ORDERS_KEY = "spiceCrustDemoOrders";
  const CUSTOMERS_KEY = "spiceCrustCustomers";

  const STATUSES = ["Pending", "Preparing", "Delivered", "Cancelled"];
  const fallbackImage = "images/food-fallback.svg";
  const sections = ["dashboard", "menu", "customers", "orders", "order-items", "profile"];

  let menuItems = [];
  let orders = [];
  let customers = [];
  let menuModal;

  const byId = (id) => document.getElementById(id);

  const escapeHtml = (value) => String(value == null ? "" : value).replace(/[&<>"']/g, (character) => ({
    "&": "&amp;",
    "<": "&lt;",
    ">": "&gt;",
    '"': "&quot;",
    "'": "&#39;"
  })[character]);

  const money = (value) => `₹${Number(value || 0).toFixed(2)}`;

  const readArray = (key) => {
    const raw = localStorage.getItem(key);
    if (!raw) return [];

    const parsed = JSON.parse(raw);

    if (!Array.isArray(parsed)) {
      throw new Error(`Stored data for ${key} is not a list.`);
    }

    return parsed;
  };

  const saveArray = (key, value) => {
    localStorage.setItem(key, JSON.stringify(value));
  };

  const statusBadge = (status) => {
    const valid = STATUSES.includes(status) ? status : "Pending";

    const classes = {
      Pending: "status-pending",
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
        Check browser storage and reload.
      </div>`;

    console.error("Admin dashboard error:", error);
  };

  const setEmpty = (id, isEmpty) => {
    byId(id).classList.toggle("d-none", !isEmpty);
  };

  const parseAmount = (value) => {
    const amount = Number(String(value || "").replace(/[^\d.]/g, ""));
    return Number.isFinite(amount) ? amount : 0;
  };

  const orderFoodItems = (order) => {
    if (Array.isArray(order.items)) {
      return order.items.map((item) => ({
        name: String(item.name || "Food item"),
        quantity: Math.max(1, Number(item.quantity || item.qty) || 1),
        price: Number(item.price) || 0
      }));
    }

    return String(order.foodItems || "").split(/\s*,\s*/).filter(Boolean).map((text) => {
      const match = text.match(/^(.*?)\s+\(x(\d+)\)$/i);
      const name = (match ? match[1] : text).trim();
      const quantity = match ? Math.max(1, Number(match[2]) || 1) : 1;

      const menuItem = menuItems.find(
        (item) => item.name.toLowerCase() === name.toLowerCase()
      );

      const price = menuItem
        ? Number(menuItem.price)
        : parseAmount(order.totalAmount) / quantity;

      return { name, quantity, price };
    });
  };

  const safeImage = (image) => {
    const value = String(image || "").trim();

    return /^(https?:\/\/|\/|\.\/|images\/)/i.test(value)
      ? value
      : fallbackImage;
  };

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

  function renderDashboard() {
    byId("totalMenuItems").textContent = String(menuItems.length);
    byId("totalOrders").textContent = String(orders.length);
    byId("totalCustomers").textContent = String(customers.length);

    byId("pendingOrders").textContent = String(
      orders.filter((order) =>
        (STATUSES.includes(order.status) ? order.status : "Pending") === "Pending"
      ).length
    );

    const recent = orders.slice(0, 5);

    byId("recentOrdersBody").innerHTML = recent.map((order) => `
      <tr>
        <td class="fw-bold">#${escapeHtml(order.orderId || "")}</td>
        <td>${escapeHtml(order.customerName || "Guest")}</td>
        <td>${escapeHtml(
          order.foodItems ||
          orderFoodItems(order).map((item) => `${item.name} (x${item.quantity})`).join(", ")
        )}</td>
        <td>${escapeHtml(order.orderDate || "")}</td>
        <td class="fw-bold">${escapeHtml(order.totalAmount || "")}</td>
        <td>${statusBadge(order.status)}</td>
      </tr>
    `).join("");

    setEmpty("recentOrdersEmpty", recent.length === 0);
  }

  function renderMenu() {
    byId("menuItemsBody").innerHTML = menuItems.map((item) => `
      <tr>
        <td>
          <div class="d-flex align-items-center gap-3">
            <img class="admin-food-thumb"
              src="${escapeHtml(safeImage(item.image))}"
              alt=""
              onerror="this.src='${fallbackImage}'">
            <span class="fw-semibold">${escapeHtml(item.name)}</span>
          </div>
        </td>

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
      </tr>
    `).join("");

    setEmpty("menuItemsEmpty", menuItems.length === 0);
    renderDashboard();
  }

  function renderCustomers() {
    const query = byId("customerSearch").value.trim().toLowerCase();

    const filtered = customers.filter((customer) => [
      customer.accountId,
      customer.name,
      customer.email,
      customer.phone,
      customer.address
    ].some((value) => String(value || "").toLowerCase().includes(query)));

    byId("customersBody").innerHTML = filtered.map((customer) => `
      <tr>
        <td class="fw-semibold">${escapeHtml(customer.accountId || "—")}</td>
        <td>${escapeHtml(customer.name || "—")}</td>
        <td>${escapeHtml(customer.email || "—")}</td>
        <td>${escapeHtml(customer.phone || "—")}</td>
        <td>${escapeHtml(customer.address || "Not provided")}</td>
      </tr>
    `).join("");

    setEmpty("customersEmpty", filtered.length === 0);
  }

  function renderOrders() {
    byId("ordersBody").innerHTML = orders.map((order, index) => {
      const status = STATUSES.includes(order.status) ? order.status : "Pending";

      return `
        <tr>
          <td class="fw-bold">#${escapeHtml(order.orderId || "")}</td>
          <td>${escapeHtml(order.customerName || "Guest")}</td>
          <td>${escapeHtml(order.orderDate || "")}</td>
          <td class="fw-bold">${escapeHtml(order.totalAmount || "")}</td>

          <td>
            <select class="form-select form-select-sm admin-order-status"
              data-order-index="${index}"
              aria-label="Status for order ${escapeHtml(order.orderId || index + 1)}">

              ${STATUSES.map((option) => `
                <option value="${option}"${option === status ? " selected" : ""}>
                  ${option}
                </option>
              `).join("")}

            </select>
          </td>
        </tr>
      `;
    }).join("");

    setEmpty("ordersEmpty", orders.length === 0);

    byId("ordersBody").querySelectorAll(".admin-order-status").forEach((select) => {
      select.addEventListener("change", () => {
        const index = Number(select.dataset.orderIndex);

        if (!Number.isInteger(index) || !orders[index] || !STATUSES.includes(select.value)) {
          return;
        }

        orders[index].status = select.value;
        saveArray(ORDERS_KEY, orders);
        renderDashboard();
      });
    });

    renderDashboard();
  }

  function renderOrderItems() {
    const rows = [];

    orders.forEach((order) => {
      orderFoodItems(order).forEach((item) => {
        rows.push(`
          <tr>
            <td class="fw-bold">#${escapeHtml(order.orderId || "")}</td>
            <td>${escapeHtml(item.name)}</td>
            <td>${item.quantity}</td>
            <td>${money(item.price)}</td>
            <td class="fw-bold">${money(item.price * item.quantity)}</td>
          </tr>
        `);
      });
    });

    byId("orderItemsBody").innerHTML = rows.join("");
    setEmpty("orderItemsEmpty", rows.length === 0);
  }

  function renderAll() {
    renderDashboard();
    renderMenu();
    renderCustomers();
    renderOrders();
    renderOrderItems();
  }

  function openMenuItem(item) {
    byId("menuItemForm").reset();

    byId("menuItemId").value = item ? String(item.id) : "";
    byId("menuItemName").value = item ? item.name : "";
    byId("menuItemCategory").value = item ? item.category : "";
    byId("menuItemPrice").value = item ? String(item.price) : "";
    byId("menuItemImage").value = item ? item.image || "" : "";
    byId("menuItemAvailable").checked = item ? Boolean(item.available) : true;

    byId("menuItemModalTitle").textContent = item
      ? "Edit Food Item"
      : "Add Food Item";

    menuModal.show();
  }

  function startDashboard() {
    let session;

    try {
      session = JSON.parse(localStorage.getItem(SESSION_KEY) || "null");
    } catch (error) {
      showError(error);
      return;
    }

    if (!session || session.adminId !== "spiceCrustAdmin") {
      window.location.replace("admin-login.php");
      return;
    }

    try {
      const storedMenu = localStorage.getItem(MENU_KEY);

      menuItems = storedMenu === null
        ? MENU_CATALOG.map((item) => ({
            id: item.id,
            name: item.name,
            image: item.image,
            category: item.category,
            price: item.price,
            available: true
          }))
        : readArray(MENU_KEY);

      if (storedMenu === null) {
        saveArray(MENU_KEY, menuItems);
      }

      orders = readArray(ORDERS_KEY);
      customers = readArray(CUSTOMERS_KEY);

      const savedProfile = JSON.parse(localStorage.getItem(PROFILE_KEY) || "null") || {};

      const username = savedProfile.username || session.username || "Restaurant Admin";
      const email = savedProfile.email || session.email || "admin@spiceandcrust.com";

      byId("adminHeaderName").textContent = username;
      byId("adminUsername").value = username;
      byId("adminEmail").value = email;

      byId("dashboardDate").textContent =
        new Intl.DateTimeFormat(undefined, { dateStyle: "long" }).format(new Date());

      menuModal = new bootstrap.Modal(byId("menuItemModal"));

      renderAll();

    } catch (error) {
      showError(error);
      return;
    }

    document.querySelectorAll("[data-section]").forEach((button) => {
      button.addEventListener("click", () => showSection(button.dataset.section));
    });

    byId("adminLogoutButton").addEventListener("click", () => {
      localStorage.removeItem(SESSION_KEY);
      window.location.replace("admin-login.php");
    });

    byId("customerSearch").addEventListener("input", renderCustomers);

    byId("addMenuItemButton").addEventListener("click", () => openMenuItem(null));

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
        const itemId = deleteButton.dataset.deleteItem;

        menuItems = menuItems.filter(
          (item) => String(item.id) !== itemId
        );

        saveArray(MENU_KEY, menuItems);
        renderMenu();
      }
    });

    byId("menuItemForm").addEventListener("submit", (event) => {
      event.preventDefault();

      const idValue = byId("menuItemId").value;
      const image = byId("menuItemImage").value.trim() || fallbackImage;

      const item = {
        id: idValue ? Number(idValue) : Date.now(),
        name: byId("menuItemName").value.trim(),
        category: byId("menuItemCategory").value.trim(),
        price: Number(byId("menuItemPrice").value),
        image,
        available: byId("menuItemAvailable").checked
      };

      if (!Number.isFinite(item.price) || item.price <= 0) return;

      if (idValue) {
        const index = menuItems.findIndex(
          (entry) => String(entry.id) === idValue
        );

        if (index >= 0) {
          menuItems[index] = item;
        }
      } else {
        menuItems.unshift(item);
      }

      saveArray(MENU_KEY, menuItems);
      renderMenu();
      menuModal.hide();
    });

    byId("adminProfileForm").addEventListener("submit", (event) => {
      event.preventDefault();

      const profile = {
        username: byId("adminUsername").value.trim(),
        email: byId("adminEmail").value.trim()
      };

      localStorage.setItem(PROFILE_KEY, JSON.stringify(profile));

      byId("adminHeaderName").textContent = profile.username;
      byId("profileSavedMessage").classList.remove("d-none");
    });
  }

  document.addEventListener("DOMContentLoaded", startDashboard);

})();
</script>

<?php include 'footer.php'; ?>
