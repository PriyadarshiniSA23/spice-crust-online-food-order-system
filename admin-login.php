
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
        <span class="brand-subtext">Administrator Access</span>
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
            <span class="section-eyebrow">Admin Account</span>
            <h1 class="h2 fw-bold mb-1">Admin Login</h1>
            <p class="text-muted small mb-0">
              Sign in to manage Spice &amp; Crust.
            </p>
          </div>

          <div id="adminLoginAlert" class="alert d-none rounded-3 small" role="alert"></div>

          <form id="adminLoginForm" novalidate>

            <div class="mb-3">
              <label for="adminLoginUsername" class="form-label fw-semibold">Username</label>
              <input id="adminLoginUsername" name="username" type="text" class="form-control" autocomplete="username" required>
              <div class="invalid-feedback">Enter your username.</div>
            </div>

            <div class="mb-4">
              <label for="adminLoginPassword" class="form-label fw-semibold">Password</label>
              <div class="password-input-wrap">
                <input id="adminLoginPassword" name="password" type="password" class="form-control" autocomplete="current-password" required>
                <button type="button" class="password-toggle-btn" data-password-toggle aria-label="Show password" aria-controls="adminLoginPassword" aria-pressed="false" title="Show password">
                  <i class="bi bi-eye" aria-hidden="true"></i>
                </button>
              </div>
              <div class="invalid-feedback">Enter your password.</div>
            </div>

            <button type="submit" class="btn btn-brand w-100">
              <i class="bi bi-box-arrow-in-right me-2"></i>Admin Login
            </button>

          </form>

          <p class="text-muted small text-center mt-4 mb-0">
            Administrator credentials are validated by the server.
          </p>

        </div>
      </div>
    </div>
  </div>
</main>

<script>
(() => {
  const SESSION_KEY = "spiceCrustAdminSession";

  const form = document.getElementById("adminLoginForm");
  const alertBox = document.getElementById("adminLoginAlert");

  form.addEventListener("submit", async (event) => {
    event.preventDefault();

    form.classList.add("was-validated");
    alertBox.className = "alert d-none rounded-3 small";

    if (!form.checkValidity()) return;

    try {
      const formData = new FormData(form);
      formData.append("action", "login");
      const response = await fetch("admin-auth-api.php", {
        method: "POST",
        credentials: "same-origin",
        body: formData
      });
      const result = await response.json();

      if (!response.ok || !result.success) {
        throw new Error(result.message || "The username or password is incorrect.");
      }

      localStorage.setItem(SESSION_KEY, JSON.stringify(result.admin));
      window.location.assign("admin-dashboard.php");
    } catch (error) {
      alertBox.className = "alert alert-danger rounded-3 small";
      alertBox.textContent = error.message || "Could not sign in. Try again.";
      console.error("Admin login error:", error);
    }
  });
})();
</script>

<?php include 'admin-footer.php'; ?>