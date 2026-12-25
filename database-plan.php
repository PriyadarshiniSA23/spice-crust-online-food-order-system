<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Database Table Plan | Online Food Order System</title>
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="css/style.css?v=4">
</head>
<body>

  <!-- Navigation Bar -->
  <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container">
      <a class="navbar-brand" href="index.html">
        <img src="images/brand-logo.svg" alt="Spice & Crust Logo" class="brand-logo-img">
        <div>
          <span class="fs-5 d-block lh-1">Spice &amp; Crust</span>
          <span class="brand-subtext">Online Food Order System</span>
        </div>
      </a>
      <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNavbar">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 gap-lg-1 align-items-lg-center">
          <li class="nav-item">
            <a class="nav-link" href="index.html"><i class="bi bi-house-door me-1"></i>Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="menu.html"><i class="bi bi-grid me-1"></i>Menu</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="my-orders.html"><i class="bi bi-receipt me-1"></i>My Orders</a>
          </li>
          <li class="nav-item">
            <a class="nav-link nav-cart-link" href="order.html" aria-label="Purchase">
              <i class="bi bi-cart3" aria-hidden="true"></i>
              <span class="badge rounded-pill text-bg-warning cart-count-badge d-none">0</span>
              <span class="visually-hidden">Purchase</span>
            </a>
          </li>
          <li class="nav-item">
            <a href="admin-login.html" class="nav-link admin-entry-link" aria-label="Admin Login" title="Admin Login">
              <i class="bi bi-shield-lock" aria-hidden="true"></i><span class="visually-hidden">Admin Login</span>
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <main>
    <!-- Page Banner -->
    <section class="page-banner">
      <div class="container">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb small mb-2">
            <li class="breadcrumb-item"><a href="index.html">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Database Plan</li>
          </ol>
        </nav>
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
          <div>
            <h1 class="fw-bold mb-1">Database Table Planning &amp; Schema</h1>
            <p class="mb-0 opacity-75">Relational SQL schema blueprint for the Online Food Order System designed by Rasiga.</p>
          </div>
          <button type="button" class="btn btn-brand align-self-start align-self-md-center" onclick="copySqlSchema()">
            <i class="bi bi-clipboard-check me-2"></i>Copy SQL Script
          </button>
        </div>
      </div>
    </section>

    <section class="py-5">
      <div class="container">
        <!-- Entity Relationship Overview -->
        <div class="surface-card p-4 mb-5">
          <div class="row g-3 align-items-center">
            <div class="col-lg-8">
              <span class="section-eyebrow">Architecture Overview</span>
              <h3 class="fw-bold mb-2">Relational Database Design</h3>
              <p class="text-muted mb-0">
                Customer and order IDs are permanent prefixed string identifiers. Customer Number and Order Number are separate display-only serials recalculated from current records.
                Orders reference customers through <code>customer_id</code>; order items and payments reference orders through the permanent <code>order_id</code>.
                <code>item_id</code> and payment IDs remain numeric.
              </p>
            </div>
            <div class="col-lg-4 text-lg-end">
              <div class="p-3 rounded-4 d-inline-block text-start" style="background-color: var(--cream-bg); border: 1px solid var(--border-warm);">
                <div class="small fw-bold mb-1"><span class="badge text-bg-warning me-2">PK</span>Primary Key</div>
                <div class="small fw-bold mb-1"><span class="badge text-bg-primary me-2">FK</span>Foreign Key</div>
                <div class="small fw-bold mb-0"><span class="badge text-bg-secondary me-2">UQ</span>Unique Constraint</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Table 1: admins -->
        <div class="mb-5">
          <div class="d-flex align-items-center gap-2 mb-3">
            <span class="badge rounded-pill text-bg-dark px-3 py-2">Table 1</span>
            <h3 class="fw-bold mb-0"><code>admins</code></h3>
          </div>
          <p class="text-muted small mb-3">Stores restaurant administrator credentials for managing the menu and orders.</p>
          <div class="table-custom-wrapper">
            <div class="table-responsive">
              <table class="table table-hover table-custom mb-0">
                <thead>
                  <tr>
                    <th>Column Name</th>
                    <th>SQL Data Type</th>
                    <th>Key / Constraint</th>
                    <th>Description</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td class="fw-bold"><code>admin_id</code></td>
                    <td><code>INT AUTO_INCREMENT</code></td>
                    <td><span class="badge text-bg-warning">PK</span> <code>PRIMARY KEY</code></td>
                    <td>Unique identifier for each administrator</td>
                  </tr>
                  <tr>
                    <td class="fw-bold"><code>username</code></td>
                    <td><code>VARCHAR(50)</code></td>
                    <td><span class="badge text-bg-secondary">UQ</span> <code>NOT NULL, UNIQUE</code></td>
                    <td>Display username for the admin account</td>
                  </tr>
                  <tr>
                    <td class="fw-bold"><code>email</code></td>
                    <td><code>VARCHAR(100)</code></td>
                    <td><span class="badge text-bg-secondary">UQ</span> <code>NOT NULL, UNIQUE</code></td>
                    <td>Admin login email address</td>
                  </tr>
                  <tr>
                    <td class="fw-bold"><code>password</code></td>
                    <td><code>VARCHAR(255)</code></td>
                    <td><code>NOT NULL</code></td>
                    <td>Hashed password (bcrypt / Argon2)</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Table 2: menu_items -->
        <div class="mb-5">
          <div class="d-flex align-items-center gap-2 mb-3">
            <span class="badge rounded-pill text-bg-dark px-3 py-2">Table 2</span>
            <h3 class="fw-bold mb-0"><code>menu_items</code></h3>
          </div>
          <p class="text-muted small mb-3">Stores all food dishes, descriptions, pricing, categories, and availability status.</p>
          <div class="table-custom-wrapper">
            <div class="table-responsive">
              <table class="table table-hover table-custom mb-0">
                <thead>
                  <tr>
                    <th>Column Name</th>
                    <th>SQL Data Type</th>
                    <th>Key / Constraint</th>
                    <th>Description</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td class="fw-bold"><code>item_id</code></td>
                    <td><code>INT AUTO_INCREMENT</code></td>
                    <td><span class="badge text-bg-warning">PK</span> <code>PRIMARY KEY</code></td>
                    <td>Unique identifier for each menu dish</td>
                  </tr>
                  <tr>
                    <td class="fw-bold"><code>item_name</code></td>
                    <td><code>VARCHAR(120)</code></td>
                    <td><code>NOT NULL</code></td>
                    <td>Name of the food item (e.g., Hyderabadi Biryani)</td>
                  </tr>
                  <tr>
                    <td class="fw-bold"><code>description</code></td>
                    <td><code>TEXT</code></td>
                    <td><code>NULL</code></td>
                    <td>Ingredients and preparation details</td>
                  </tr>
                  <tr>
                    <td class="fw-bold"><code>price</code></td>
                    <td><code>DECIMAL(10, 2)</code></td>
                    <td><code>NOT NULL</code></td>
                    <td>Unit selling price of the dish</td>
                  </tr>
                  <tr>
                    <td class="fw-bold"><code>image</code></td>
                    <td><code>VARCHAR(255)</code></td>
                    <td><code>NOT NULL</code></td>
                    <td>Image path or CDN URL of the dish</td>
                  </tr>
                  <tr>
                    <td class="fw-bold"><code>category</code></td>
                    <td><code>VARCHAR(50)</code></td>
                    <td><code>NOT NULL</code></td>
                    <td>Food category (Biryani, Pizza, Burger, etc.)</td>
                  </tr>
                  <tr>
                    <td class="fw-bold"><code>availability</code></td>
                    <td><code>BOOLEAN</code></td>
                    <td><code>DEFAULT TRUE</code></td>
                    <td>Indicates whether the item is in stock</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Table 3: orders -->
        <div class="mb-5">
          <div class="d-flex align-items-center gap-2 mb-3">
            <span class="badge rounded-pill text-bg-dark px-3 py-2">Table 3</span>
            <h3 class="fw-bold mb-0"><code>orders</code></h3>
          </div>
          <p class="text-muted small mb-3">Stores customer delivery details, order timestamp, total bill amount, and fulfillment status.</p>
          <div class="table-custom-wrapper">
            <div class="table-responsive">
              <table class="table table-hover table-custom mb-0">
                <thead>
                  <tr>
                    <th>Column Name</th>
                    <th>SQL Data Type</th>
                    <th>Key / Constraint</th>
                    <th>Description</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td class="fw-bold"><code>order_id</code></td>
                    <td><code>VARCHAR(20)</code></td>
                    <td><span class="badge text-bg-warning">PK</span> <code>PRIMARY KEY</code></td>
                    <td>Permanent ID such as ORD-000001</td>
                  </tr>
                  <tr>
                    <td class="fw-bold"><code>order_number</code></td>
                    <td><code>INT</code></td>
                    <td><code>Display serial only</code></td>
                    <td>Current position in the order list; not a key</td>
                  </tr>
                  <tr>
                    <td class="fw-bold"><code>customer_id</code></td>
                    <td><code>VARCHAR(20)</code></td>
                    <td><span class="badge text-bg-primary">FK</span> <code>REFERENCES customers(customer_id)</code></td>
                    <td>Permanent customer reference</td>
                  </tr>
                  <tr>
                    <td class="fw-bold"><code>customer_name</code></td>
                    <td><code>VARCHAR(100)</code></td>
                    <td><code>NOT NULL</code></td>
                    <td>Full name of the customer</td>
                  </tr>
                  <tr>
                    <td class="fw-bold"><code>email</code></td>
                    <td><code>VARCHAR(100)</code></td>
                    <td><code>NOT NULL</code></td>
                    <td>Customer email for order notifications</td>
                  </tr>
                  <tr>
                    <td class="fw-bold"><code>phone</code></td>
                    <td><code>VARCHAR(20)</code></td>
                    <td><code>NOT NULL</code></td>
                    <td>Contact phone number for delivery</td>
                  </tr>
                  <tr>
                    <td class="fw-bold"><code>address</code></td>
                    <td><code>TEXT</code></td>
                    <td><code>NOT NULL</code></td>
                    <td>Complete doorstep delivery address</td>
                  </tr>
                  <tr>
                    <td class="fw-bold"><code>order_date</code></td>
                    <td><code>DATETIME</code></td>
                    <td><code>DEFAULT CURRENT_TIMESTAMP</code></td>
                    <td>Date and time when the order was placed</td>
                  </tr>
                  <tr>
                    <td class="fw-bold"><code>total_amount</code></td>
                    <td><code>DECIMAL(10, 2)</code></td>
                    <td><code>NOT NULL</code></td>
                    <td>Final payable order total</td>
                  </tr>
                  <tr>
                    <td class="fw-bold"><code>status</code></td>
                    <td><code>ENUM('Pending','Preparing','Delivered','Cancelled')</code></td>
                    <td><code>DEFAULT 'Pending'</code></td>
                    <td>Current workflow status of the order</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Table 4: order_items -->
        <div class="mb-5">
          <div class="d-flex align-items-center gap-2 mb-3">
            <span class="badge rounded-pill text-bg-dark px-3 py-2">Table 4</span>
            <h3 class="fw-bold mb-0"><code>order_items</code></h3>
          </div>
          <p class="text-muted small mb-3">Junction table linking each order to one or more ordered menu items with quantities and subtotals.</p>
          <div class="table-custom-wrapper">
            <div class="table-responsive">
              <table class="table table-hover table-custom mb-0">
                <thead>
                  <tr>
                    <th>Column Name</th>
                    <th>SQL Data Type</th>
                    <th>Key / Constraint</th>
                    <th>Description</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td class="fw-bold"><code>order_item_id</code></td>
                    <td><code>INT AUTO_INCREMENT</code></td>
                    <td><span class="badge text-bg-warning">PK</span> <code>PRIMARY KEY</code></td>
                    <td>Unique identifier for each line item</td>
                  </tr>
                  <tr>
                    <td class="fw-bold"><code>order_id</code></td>
                    <td><code>VARCHAR(20)</code></td>
                    <td><span class="badge text-bg-primary">FK</span> <code>REFERENCES orders(order_id)</code></td>
                    <td>Links line item to parent order</td>
                  </tr>
                  <tr>
                    <td class="fw-bold"><code>item_id</code></td>
                    <td><code>INT</code></td>
                    <td><span class="badge text-bg-primary">FK</span> <code>REFERENCES menu_items(item_id)</code></td>
                    <td>Links line item to ordered food item</td>
                  </tr>
                  <tr>
                    <td class="fw-bold"><code>quantity</code></td>
                    <td><code>INT</code></td>
                    <td><code>NOT NULL, CHECK (quantity &gt; 0)</code></td>
                    <td>Number of units ordered</td>
                  </tr>
                  <tr>
                    <td class="fw-bold"><code>price</code></td>
                    <td><code>DECIMAL(10, 2)</code></td>
                    <td><code>NOT NULL</code></td>
                    <td>Snapshot unit price at time of order</td>
                  </tr>
                  <tr>
                    <td class="fw-bold"><code>subtotal</code></td>
                    <td><code>DECIMAL(10, 2)</code></td>
                    <td><code>NOT NULL</code></td>
                    <td>Calculated as <code>quantity * price</code></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Complete SQL DDL Preview -->
        <div class="surface-card p-4">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0"><i class="bi bi-code-square text-warning me-2"></i>SQL DDL Reference Script</h4>
            <button type="button" class="btn btn-outline-brand btn-sm" onclick="copySqlSchema()">
              <i class="bi bi-copy me-1"></i>Copy SQL
            </button>
          </div>
          <pre id="sqlSchemaCode" class="sql-pre">CREATE TABLE customers (
  customer_number INT NOT NULL DEFAULT 0,
  customer_id VARCHAR(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  phone VARCHAR(15) NOT NULL,
  password_hash VARCHAR(255),
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE orders (
  order_number INT NOT NULL DEFAULT 0,
  order_id VARCHAR(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci PRIMARY KEY,
  customer_id VARCHAR(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  customer_name VARCHAR(100) NOT NULL,
  customer_email VARCHAR(150) NOT NULL,
  customer_phone VARCHAR(15) NOT NULL,
  delivery_address TEXT NOT NULL,
  subtotal DECIMAL(10,2) NOT NULL,
  delivery_fee DECIMAL(10,2) NOT NULL DEFAULT 30.00,
  gst_amount DECIMAL(10,2) NOT NULL,
  platform_fee DECIMAL(10,2) NOT NULL DEFAULT 5.00,
  grand_total DECIMAL(10,2) NOT NULL,
  order_status VARCHAR(30) DEFAULT 'Pending',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (customer_id) REFERENCES customers(customer_id) ON DELETE SET NULL
);

CREATE TABLE order_items (
  order_item_id INT AUTO_INCREMENT PRIMARY KEY,
  order_id VARCHAR(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  item_id INT NOT NULL,
  item_name VARCHAR(150) NOT NULL,
  unit_price DECIMAL(10,2) NOT NULL,
  quantity INT NOT NULL,
  line_total DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
  FOREIGN KEY (item_id) REFERENCES menu_items(item_id)
);

CREATE TABLE payments (
  payment_id INT AUTO_INCREMENT PRIMARY KEY,
  order_id VARCHAR(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  payment_method VARCHAR(30) NOT NULL,
  payment_amount DECIMAL(10,2) NOT NULL,
  payment_status VARCHAR(30) NOT NULL DEFAULT 'Pending',
  transaction_id VARCHAR(100) DEFAULT NULL,
  payment_reference VARCHAR(100) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  paid_at TIMESTAMP NULL DEFAULT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE
);</pre>
        </div>
      </div>
    </section>
  </main>

  <!-- Footer -->
  <footer class="footer-custom">
    <div class="container">
      <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center small gap-2">
        <span>&copy; 2026 Online Food Order System &mdash; Spice &amp; Crust Kitchen.</span>
        <span>Designed &amp; Developed by <strong class="text-warning">Rasiga</strong></span>
      </div>
    </div>
  </footer>

  <!-- Bootstrap 5 JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/script.js"></script>
</body>
</html>