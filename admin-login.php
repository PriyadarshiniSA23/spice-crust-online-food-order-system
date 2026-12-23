
<?php include 'header.php'; ?>

<header class="py-3 bg-white border-bottom">
  <div class="container">
    <a class="navbar-brand" href="index.php">
      <img src="images/brand-logo.svg" alt="Spice &amp; Crust Logo" class="brand-logo-img">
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
              <label for="adminLoginEmail" class="form-label fw-semibold">Email Address</label>
              <input id="adminLoginEmail" name="email" type="email" class="form-control" autocomplete="username" required>
              <div class="invalid-feedback">Enter a valid email address.</div>
            </div>

            <div class="mb-4">
              <label for="adminLoginPassword" class="form-label fw-semibold">Password</label>
              <input id="adminLoginPassword" name="password" type="password" class="form-control" autocomplete="current-password" required>
              <div class="invalid-feedback">Enter your password.</div>
            </div>

            <button type="submit" class="btn btn-brand w-100">
              <i class="bi bi-box-arrow-in-right me-2"></i>Admin Login
            </button>

          </form>

          <p class="text-muted small text-center mt-4 mb-0">
            Demo login is stored in this page's frontend code and is not suitable for production use.
          </p>

        </div>
      </div>
    </div>
  </div>
</main>

<script>
(() => {
  const SESSION_KEY = "spiceCrustAdminSession";
  const ADMIN_EMAIL = "admin@gmail.com";
  const ADMIN_PASSWORD = "admin123";

  const form = document.getElementById("adminLoginForm");
  const alertBox = document.getElementById("adminLoginAlert");

  const existingSession = (() => {
    try {
      return JSON.parse(localStorage.getItem(SESSION_KEY) || "null");
    } catch (error) {
      return null;
    }
  })();

  if (existingSession && existingSession.adminId === "spiceCrustAdmin") {
    window.location.replace("admin-dashboard.php");
    return;
  }

  form.addEventListener("submit", (event) => {
    event.preventDefault();

    form.classList.add("was-validated");
    alertBox.className = "alert d-none rounded-3 small";

    if (!form.checkValidity()) return;

    const email = document.getElementById("adminLoginEmail").value.trim().toLowerCase();
    const password = document.getElementById("adminLoginPassword").value;

    if (email !== ADMIN_EMAIL || password !== ADMIN_PASSWORD) {
      alertBox.className = "alert alert-danger rounded-3 small";
      alertBox.textContent = "The email or password is incorrect.";
      return;
    }

    try {
      localStorage.setItem(SESSION_KEY, JSON.stringify({
        adminId: "spiceCrustAdmin",
        username: "Administrator",
        email: ADMIN_EMAIL
      }));
    } catch (error) {
      alertBox.className = "alert alert-danger rounded-3 small";
      alertBox.textContent = "Could not create an admin session. Enable browser storage and try again.";
      console.error("Could not save admin session:", error);
      return;
    }

    window.location.assign("admin-dashboard.php");
  });
})();
</script>

<?php include 'footer.php'; ?>
