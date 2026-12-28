
<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}

$customerLoggedIn = isset($_SESSION['customer_id'], $_SESSION['customer_email']);
?>

<?php include 'header.php'; ?>
<?php include 'navbar.php'; ?>

<main>
  <!-- Hero Section -->
  <section class="hero-section">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-7">
          <div class="hero-badge mb-3">
            <i class="bi bi-lightning-charge-fill"></i>
            <span>Freshly Prepared &amp; Delivered in 30 Mins</span>
          </div>

          <h1 class="hero-title mb-3">Delicious Food, Delivered Fresh to Your Doorstep</h1>

          <p class="hero-subtitle mb-4">
            Craving aromatic Hyderabadi Biryani, wood-fired artisan pizzas, juicy smash burgers, or comforting Indian meals? Craft your meal with Spice &amp; Crust Kitchen today.
          </p>

          <div class="d-flex flex-wrap gap-3">
            <a href="menu.php" class="btn btn-cream btn-lg px-4">
              <i class="bi bi-compass me-2"></i>Explore Menu
            </a>
            <?php if (!$customerLoggedIn): ?>
              <a href="login.php" class="btn btn-brand btn-lg px-4">
                <i class="bi bi-box-arrow-in-right me-2"></i>Login to order
              </a>
            <?php endif; ?>
          </div>

          <div class="row row-cols-3 g-3 mt-4 pt-2" style="max-width: 480px;">
            <div class="col">
              <div class="fs-4 fw-bold text-warning">4.9★</div>
              <small class="text-light opacity-75">Customer Rating</small>
            </div>

            <div class="col">
              <div class="fs-4 fw-bold text-warning">50+</div>
              <small class="text-light opacity-75">Signature Dishes</small>
            </div>

            <div class="col">
              <div class="fs-4 fw-bold text-warning">30m</div>
              <small class="text-light opacity-75">Avg. Delivery</small>
            </div>
          </div>
        </div>

        <div class="col-lg-5 d-none d-lg-block">
          <div class="hero-stats-card">
            <div class="d-flex align-items-center gap-3 mb-3">
              <img
                src="uploads/hyderabadi-chicken-dum-biryani.jpg"
                alt="Chef Special Biryani"
                class="rounded-4 object-fit-cover"
                width="84"
                height="84"
                onerror="this.src='images/food-fallback.svg'">

              <div>
                <span class="badge text-bg-warning mb-1">Chef's Bestseller</span>
                <h5 class="fw-bold mb-1">Hyderabadi Dum Biryani</h5>
                <div class="text-muted small">
                  <i class="bi bi-star-fill text-warning me-1"></i>4.9 (1.2k+ orders)
                </div>
              </div>
            </div>

            <div class="d-flex justify-content-between align-items-center pt-3 border-top">
              <div>
                <small class="text-muted d-block">Starting at</small>
                <span class="fs-4 fw-bold text-dark">₹299</span>
              </div>

              <a href="order.php" onclick="quickOrderHyderabadiBiryani()" class="btn btn-brand btn-sm px-3">
                Quick Order <i class="bi bi-arrow-right ms-1"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Popular Food Categories -->
  <section class="py-5">
    <div class="container">
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
        <div>
          <span class="section-eyebrow">What's On Your Mind?</span>
          <h2 class="fw-bold mb-0">Popular Food Categories</h2>
        </div>

        <a href="menu.php" class="text-decoration-none fw-semibold text-dark">
          View Full Menu <i class="bi bi-arrow-right text-warning ms-1"></i>
        </a>
      </div>

      <div class="row row-cols-2 row-cols-sm-3 row-cols-lg-6 g-3">

        <div class="col">
          <a href="menu.php?category=Biryani" class="category-card">
            <img src="uploads/hyderabadi-chicken-dum-biryani.jpg" alt="Biryani" class="category-thumb" onerror="this.src='images/food-fallback.svg'">
            <h6 class="fw-bold mb-1">Biryani</h6>
            <small class="text-muted">Royal Dum Pots</small>
          </a>
        </div>

        <div class="col">
          <a href="menu.php?category=Pizza" class="category-card">
            <img src="uploads/classic-margherita-pizza.jpg" alt="Pizza" class="category-thumb" onerror="this.src='images/food-fallback.svg'">
            <h6 class="fw-bold mb-1">Pizza</h6>
            <small class="text-muted">Wood-Fired Crust</small>
          </a>
        </div>

        <div class="col">
          <a href="menu.php?category=Burger" class="category-card">
            <img src="uploads/signature-smash-cheeseburger.jpg" alt="Burger" class="category-thumb" onerror="this.src='images/food-fallback.svg'">
            <h6 class="fw-bold mb-1">Burger</h6>
            <small class="text-muted">Juicy &amp; Crispy</small>
          </a>
        </div>

        <div class="col">
          <a href="menu.php?category=Indian%20Meals" class="category-card">
            <img src="uploads/grand-maharaja-indian-thali.jpg" alt="Indian Meals" class="category-thumb" onerror="this.src='images/food-fallback.svg'">
            <h6 class="fw-bold mb-1">Indian Meals</h6>
            <small class="text-muted">Wholesome Thalis</small>
          </a>
        </div>

        <div class="col">
          <a href="menu.php?category=Desserts" class="category-card">
            <img src="uploads/belgian-chocolate-fudge-cake.jpg" alt="Desserts" class="category-thumb" onerror="this.src='images/food-fallback.svg'">
            <h6 class="fw-bold mb-1">Desserts</h6>
            <small class="text-muted">Sweet Indulgence</small>
          </a>
        </div>

        <div class="col">
          <a href="menu.php?category=Beverages" class="category-card">
            <img src="uploads/caramel-cold-brew-coffee.jpg" alt="Beverages" class="category-thumb" onerror="this.src='images/food-fallback.svg'">
            <h6 class="fw-bold mb-1">Beverages</h6>
            <small class="text-muted">Chilled &amp; Brewed</small>
          </a>
        </div>

      </div>
    </div>
  </section>

  <!-- Featured Food Items -->
  <section class="py-5 bg-white border-top border-bottom" style="border-color: var(--border-warm) !important;">
    <div class="container">

      <div class="text-center mb-5">
        <span class="section-eyebrow">Most Loved Dishes</span>
        <h2 class="fw-bold">Featured Food Items</h2>
        <p class="text-muted mx-auto" style="max-width: 560px;">
          Handpicked bestsellers prepared fresh to order with authentic spices and farm-fresh ingredients.
        </p>
      </div>

      <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">

        <!-- Featured 1 -->
        <div class="col">
          <div class="food-card">
            <div class="food-img-wrapper">
              <img src="uploads/hyderabadi-chicken-dum-biryani.jpg" alt="Hyderabadi Chicken Dum Biryani" onerror="this.src='images/food-fallback.svg'">
              <span class="food-badge-top">Bestseller</span>
              <span class="food-rating-badge"><i class="bi bi-star-fill text-warning me-1"></i>4.9</span>
            </div>

            <div class="food-card-body">
              <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                <h5 class="fw-bold mb-0">Hyderabadi Chicken Dum Biryani</h5>
                <span class="diet-dot non-veg mt-1" title="Non-Vegetarian"></span>
              </div>

              <p class="text-muted small mb-3 flex-grow-1">
                Fragrant saffron basmati rice slow-cooked with tender marinated chicken and mint raita.
              </p>

              <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                <span class="food-price">₹299</span>
                <button type="button" class="btn btn-brand btn-sm px-3" onclick="addItemToCart('ITEM-001')">
                  <i class="bi bi-cart-plus me-1"></i>Add to Cart
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Featured 2 -->
        <div class="col">
          <div class="food-card">
            <div class="food-img-wrapper">
              <img src="uploads/classic-margherita-pizza.jpg" alt="Classic Margherita Pizza" onerror="this.src='images/food-fallback.svg'">
              <span class="food-badge-top">Wood-Fired</span>
              <span class="food-rating-badge"><i class="bi bi-star-fill text-warning me-1"></i>4.8</span>
            </div>

            <div class="food-card-body">
              <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                <h5 class="fw-bold mb-0">Classic Margherita Pizza</h5>
                <span class="diet-dot mt-1" title="Vegetarian"></span>
              </div>

              <p class="text-muted small mb-3 flex-grow-1">
                Hand-stretched crust layered with San Marzano tomato sauce, fresh mozzarella, and basil leaves.
              </p>

              <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                <span class="food-price">₹279</span>
                <button type="button" class="btn btn-brand btn-sm px-3" onclick="addItemToCart('ITEM-003')">
                  <i class="bi bi-cart-plus me-1"></i>Add to Cart
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Featured 3 -->
        <div class="col">
          <div class="food-card">
            <div class="food-img-wrapper">
              <img src="uploads/grand-maharaja-indian-thali.jpg" alt="Grand Maharaja Indian Thali" onerror="this.src='images/food-fallback.svg'">
              <span class="food-badge-top">Chef's Choice</span>
              <span class="food-rating-badge"><i class="bi bi-star-fill text-warning me-1"></i>4.9</span>
            </div>

            <div class="food-card-body">
              <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                <h5 class="fw-bold mb-0">Grand Maharaja Indian Thali</h5>
                <span class="diet-dot mt-1" title="Vegetarian"></span>
              </div>

              <p class="text-muted small mb-3 flex-grow-1">
                A royal platter with paneer butter masala, dal makhani, jeera rice, 2 butter naans, and dessert.
              </p>

              <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                <span class="food-price">₹329</span>
                <button type="button" class="btn btn-brand btn-sm px-3" onclick="addItemToCart('ITEM-009')">
                  <i class="bi bi-cart-plus me-1"></i>Add to Cart
                </button>
              </div>
            </div>
          </div>
        </div>

      </div>

      <div class="text-center mt-5">
        <a href="menu.php" class="btn btn-outline-brand btn-lg px-4">
          Browse All 15+ Dishes <i class="bi bi-arrow-right ms-2"></i>
        </a>
      </div>

    </div>
  </section>

  <!-- Special Offers Section -->
  <section class="py-5">
    <div class="container">

      <div class="mb-4">
        <span class="section-eyebrow">Save More Today</span>
        <h2 class="fw-bold mb-0">Special Offers &amp; Combos</h2>
      </div>

      <div class="row g-4">

        <div class="col-md-4">
          <div class="offer-card offer-orange">
            <span class="badge bg-white text-dark mb-3">FLAT 30% OFF</span>
            <h4 class="fw-bold text-white mb-2">First Order Feast</h4>
            <p class="opacity-90 small mb-3">
              Get flat 30% discount up to ₹150 on your first online order above ₹299.
            </p>
            <button type="button" class="coupon-pill" onclick="copyCoupon('FRESH30')">
              <i class="bi bi-ticket-perforated"></i> CODE: FRESH30
            </button>
          </div>
        </div>

        <div class="col-md-4">
          <div class="offer-card offer-brown">
            <span class="badge bg-warning text-dark mb-3">FIXED DELIVERY</span>
            <h4 class="fw-bold text-white mb-2">Flat ₹30 Delivery Fee</h4>
            <p class="opacity-90 small mb-3">
              A fixed ₹30 delivery fee is applied to every order.
            </p>
            <span class="coupon-pill">
              <i class="bi bi-truck"></i> ₹30 per order
            </span>
          </div>
        </div>

        <div class="col-md-4">
          <div class="offer-card offer-amber">
            <span class="badge bg-white text-dark mb-3">COMBO DEAL</span>
            <h4 class="fw-bold text-white mb-2">Pizza &amp; Cold Brew</h4>
            <p class="opacity-90 small mb-3">
              Save ₹100 when pairing any wood-fired pizza with our Caramel Cold Brew.
            </p>
            <button type="button" class="coupon-pill" onclick="copyCoupon('COMBO100')">
              <i class="bi bi-stars"></i> CODE: COMBO100
            </button>
          </div>
        </div>

      </div>
    </div>
  </section>

</main>

<script>
  function quickOrderHyderabadiBiryani() {
    const cartKey = "spiceCrustCart";
    let cart = [];

    try {
      const storedCart = JSON.parse(localStorage.getItem(cartKey) || "[]");
      if (Array.isArray(storedCart)) cart = storedCart;
    } catch (error) {
      cart = [];
    }

    const existingItem = cart.find((item) => String(item.id) === "ITEM-001");
    if (existingItem) {
      existingItem.qty = 1;
    } else {
      cart.push({
        id: "ITEM-001",
        name: "Hyderabadi Chicken Dum Biryani",
        price: 299,
        qty: 1
      });
    }

    localStorage.setItem(cartKey, JSON.stringify(cart));
    localStorage.setItem("selectedOrderItemId", "ITEM-001");
  }
</script>

<?php include 'footer.php'; ?>
