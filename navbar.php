
<!-- Navigation Bar -->
<?php
$currentPage = basename($_SERVER["PHP_SELF"] ?? "");
$isHomePage = $currentPage === "index.php";
$isMenuPage = $currentPage === "menu.php";
$isMyOrdersPage = $currentPage === "my-orders.php";
$isOrderPage = $currentPage === "order.php";
$isCustomerAuthPage = in_array($currentPage, ["login.php", "signup.php"], true);
$isAdminPage = in_array($currentPage, ["admin-login.php", "admin-dashboard.php"], true);
?>
<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
  <div class="container">
    <a class="navbar-brand" href="index.php">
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
          <a class="nav-link<?= $isHomePage ? " active" : "" ?>" href="index.php"<?= $isHomePage ? ' aria-current="page"' : "" ?>>
            <i class="bi bi-house-door me-1"></i>Home
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link<?= $isMenuPage ? " active" : "" ?>" href="menu.php"<?= $isMenuPage ? ' aria-current="page"' : "" ?>>
            <i class="bi bi-grid me-1"></i>Menu
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link<?= $isMyOrdersPage ? " active" : "" ?>" href="my-orders.php"<?= $isMyOrdersPage ? ' aria-current="page"' : "" ?>>
            <i class="bi bi-receipt me-1"></i>My Orders
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link nav-cart-link<?= $isOrderPage ? " active" : "" ?>" href="order.php" aria-label="Purchase"<?= $isOrderPage ? ' aria-current="page"' : "" ?>>
            <i class="bi bi-cart3" aria-hidden="true"></i>
            <span class="badge rounded-pill text-bg-warning cart-count-badge d-none">0</span>
            <span class="visually-hidden">Purchase</span>
          </a>
        </li>

        <li class="nav-item">
          <a href="login.php" class="btn btn-brand nav-login-link<?= $isCustomerAuthPage ? " active" : "" ?>" id="customerLoginNavItem"<?= $isCustomerAuthPage ? ' aria-current="page"' : "" ?>>
            <i class="bi bi-person-circle me-1"></i>Customer Login
          </a>
        </li>

        <li class="nav-item d-none customer-account-nav" id="customerAccountNavItem">
          <span class="nav-link" id="customerNavName"></span>
          <button type="button" class="btn btn-outline-brand nav-login-link" id="customerLogoutButton">
            <i class="bi bi-box-arrow-right me-1"></i>Logout
          </button>
        </li>

        <li class="nav-item">
          <a href="admin-login.php" class="nav-link admin-entry-link<?= $isAdminPage ? " active" : "" ?>" aria-label="Admin Login" title="Admin Login"<?= $isAdminPage ? ' aria-current="page"' : "" ?>>
            <i class="bi bi-shield-lock" aria-hidden="true"></i>
            <span class="visually-hidden">Admin Login</span>
          </a>
        </li>

      </ul>
    </div>
  </div>
</nav>
