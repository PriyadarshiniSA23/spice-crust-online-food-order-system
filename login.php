
<?php include 'header.php'; ?>

<header class="py-3 bg-white border-bottom">
  <div class="container d-flex align-items-center gap-3">

    <!-- Back to Home Button -->
    <a href="index.php"
       class="back-home-icon"
       title="Back to Home"
       aria-label="Back to Home">
      <i class="bi bi-arrow-left"></i>
    </a>

    <!-- Brand Logo -->
    <a class="navbar-brand mb-0" href="index.php">
      <img src="images/brand-logo.svg"
           alt="Spice &amp; Crust Logo"
           class="brand-logo-img">
      <span>
        <span class="fs-5 d-block lh-1">Spice &amp; Crust</span>
        <span class="brand-subtext">Customer Login</span>
      </span>
    </a>

  </div>
</header>

<main class="d-flex align-items-center py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8 col-lg-5">
        <div class="surface-card p-4 p-md-5">

          <div class="mb-4">
            <span class="section-eyebrow">Customer Account</span>
            <h1 class="h2 fw-bold mb-1">Welcome Back</h1>
            <p class="text-muted small mb-0">
              Sign in to view your orders and account details.
            </p>
          </div>

          <div id="customerLoginAlert" class="alert d-none rounded-3 small" role="alert"></div>

          <form id="customerLoginForm" class="needs-validation" novalidate>
            <div class="mb-3">
              <label for="customerLoginEmail" class="form-label fw-semibold">Email Address</label>
              <input type="email" class="form-control" id="customerLoginEmail" autocomplete="email" required>
              <div class="invalid-feedback">Enter a valid email address.</div>
            </div>

            <div class="mb-4">
              <label for="customerLoginPassword" class="form-label fw-semibold">Password</label>
              <div class="password-input-wrap">
                <input type="password" class="form-control" id="customerLoginPassword" minlength="6" autocomplete="current-password" required>
                <button type="button" class="password-toggle-btn" data-password-toggle aria-label="Show password" aria-controls="customerLoginPassword" aria-pressed="false" title="Show password">
                  <i class="bi bi-eye" aria-hidden="true"></i>
                </button>
              </div>
              <div class="invalid-feedback">Enter a password with at least 6 characters.</div>
            </div>

            <button type="submit" class="btn btn-brand w-100">
              <i class="bi bi-box-arrow-in-right me-2"></i>Customer Login
            </button>
          </form>

          <p class="text-center small mt-4 mb-2">
            New to Spice &amp; Crust?
            <a href="signup.php" id="customerSignupLink" class="fw-semibold">Sign Up</a>
          </p>

          <p class="text-muted small text-center mb-0">
            Use a demo password for this academic project. Do not reuse a sensitive password.
          </p>

        </div>
      </div>
    </div>
  </div>
</main>

<?php include 'footer.php'; ?>
