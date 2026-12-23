<?php include 'header.php'; ?>
<?php include 'navbar.php'; ?>

<main>
  <!-- Page Header -->
  <section class="page-banner">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb small mb-2">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Menu</li>
        </ol>
      </nav>

      <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
          <h1 class="fw-bold mb-1">Explore Our Delicious Menu</h1>
          <p class="mb-0 opacity-75">Filter by category or search for your favorite dish and add it straight to your order.</p>
        </div>

        <a href="order.php" class="btn btn-brand align-self-start align-self-md-center">
          <i class="bi bi-bag-check me-2"></i>Proceed to Order
          <span class="badge rounded-pill text-bg-light text-dark ms-1 cart-count-badge d-none">0</span>
        </a>
      </div>
    </div>
  </section>

  <!-- Search & Category Filter Controls -->
  <section class="py-4 bg-white border-bottom" style="border-color: var(--border-warm) !important;">
    <div class="container">
      <div class="row g-3 align-items-center">
        <div class="col-lg-4">
          <div class="input-group">
            <span class="input-group-text bg-white border-end-0 rounded-start-3" style="border-color: #e2cfc0;">
              <i class="bi bi-search text-muted"></i>
            </span>
            <input type="search" id="menuSearchInput" class="form-control border-start-0 rounded-end-3" placeholder="Search biryani, pizza, burger, thali...">
          </div>
        </div>

        <div class="col-lg-8">
          <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
            <button type="button" class="filter-pill category-filter-btn active" data-category="All">All Items</button>
            <button type="button" class="filter-pill category-filter-btn" data-category="Biryani">Biryani</button>
            <button type="button" class="filter-pill category-filter-btn" data-category="Pizza">Pizza</button>
            <button type="button" class="filter-pill category-filter-btn" data-category="Burger">Burger</button>
            <button type="button" class="filter-pill category-filter-btn" data-category="Indian Meals">Indian Meals</button>
            <button type="button" class="filter-pill category-filter-btn" data-category="Desserts">Desserts</button>
            <button type="button" class="filter-pill category-filter-btn" data-category="Beverages">Beverages</button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Menu Cards Grid -->
  <section class="py-5">
    <div class="container">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <p id="menuResultCount" class="text-muted fw-semibold mb-0">Showing 15 delicious dishes</p>
        <span class="small text-muted"><i class="bi bi-shield-check text-success me-1"></i>100% Hygienic Kitchen</span>
      </div>

      <div id="menuGrid" class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <!-- Populated via js/script.js -->
      </div>

      <!-- Empty Search State -->
      <div id="menuEmptyState" class="text-center py-5 d-none">
        <i class="bi bi-search fs-1 text-muted d-block mb-3"></i>
        <h4 class="fw-bold">No matching dishes found</h4>
        <p class="text-muted">Try clearing your search keyword or switching back to "All Items".</p>
      </div>
    </div>
  </section>
</main>

<?php include 'footer.php'; ?>
```