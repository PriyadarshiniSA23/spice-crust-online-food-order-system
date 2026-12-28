
<?php include 'header.php'; ?>

<header class="py-3 bg-white border-bottom">
  <div class="container d-flex justify-content-between align-items-center">
    <a class="navbar-brand" href="index.php">
      <img src="images/brand-logo.svg" alt="Spice & Crust Logo" class="brand-logo-img">
      <div>
        <span class="fs-5 d-block lh-1">Spice &amp; Crust</span>
        <span class="brand-subtext">Online Food Order System</span>
      </div>
    </a>
  </div>
</header>

<main class="d-flex align-items-center py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-9 col-lg-6">
        <div class="surface-card p-4 p-md-5">

          <div class="mb-4">
            <span class="section-eyebrow">Customer Account</span>
            <h1 class="h2 fw-bold mb-1">Create Your Account</h1>
            <p class="text-muted small mb-0">
              Sign up to keep your order history together.
            </p>
          </div>

          <div id="customerSignupAlert" class="alert d-none rounded-3 small" role="alert"></div>

          <form id="customerSignupForm" class="needs-validation" novalidate>

            <div class="mb-3">
              <label for="customerSignupName" class="form-label fw-semibold">Full Name</label>
              <input type="text" class="form-control" id="customerSignupName" autocomplete="name" required>
              <div class="invalid-feedback">Enter your full name.</div>
            </div>

            <div class="mb-3">
              <label for="customerSignupPhone" class="form-label fw-semibold">Phone Number</label>
              <input type="tel" class="form-control" id="customerSignupPhone" autocomplete="tel" pattern="[0-9+\-\s]{10,15}" required>
              <div class="invalid-feedback">Enter a valid phone number.</div>
            </div>

            <div class="mb-3">
              <label for="customerSignupEmail" class="form-label fw-semibold">Email Address</label>
              <input type="email" class="form-control" id="customerSignupEmail" autocomplete="email" required>
              <div class="invalid-feedback">Enter a valid email address.</div>
            </div>

            <div class="row g-3 mb-4">
              <div class="col-md-6">
                <label for="customerSignupPassword" class="form-label fw-semibold">Password</label>
                <div class="password-input-wrap">
                  <input type="password" class="form-control" id="customerSignupPassword" minlength="6" autocomplete="new-password" required>
                  <button type="button" class="password-toggle-btn" data-password-toggle aria-label="Show password" aria-controls="customerSignupPassword" aria-pressed="false" title="Show password">
                    <i class="bi bi-eye" aria-hidden="true"></i>
                  </button>
                </div>
                <div class="invalid-feedback">Use at least 6 characters.</div>
              </div>

              <div class="col-md-6">
                <label for="customerSignupConfirmPassword" class="form-label fw-semibold">Confirm Password</label>
                <div class="password-input-wrap">
                  <input type="password" class="form-control" id="customerSignupConfirmPassword" minlength="6" autocomplete="new-password" required>
                  <button type="button" class="password-toggle-btn" data-password-toggle aria-label="Show password" aria-controls="customerSignupConfirmPassword" aria-pressed="false" title="Show password">
                    <i class="bi bi-eye" aria-hidden="true"></i>
                  </button>
                </div>
                <div class="invalid-feedback">Confirm your password.</div>
              </div>
            </div>

            <button type="submit" class="btn btn-brand w-100">
              <i class="bi bi-person-plus me-2"></i>Create Account
            </button>

          </form>

          <p class="text-center small mt-4 mb-2">
            Already registered?
            <a href="login.php" id="customerSignupLoginLink" class="fw-semibold">Customer Login</a>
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
