
/* ==========================================================================
   Online Food Order System - Frontend UI Interactions
   Developer: Priyadarshini S A
   Database: MySQL through PHP
   ========================================================================== */

/* ---------- Default Menu Data (Fallback Information Only) ---------- */

const MENU_CATALOG = [
  { id: 1, name: "Hyderabadi Chicken Dum Biryani", category: "Biryani", price: 299, rating: "4.9", time: "30 mins", veg: false, image: "uploads/hyderabadi-chicken-dum-biryani.jpg", description: "Fragrant basmati rice slow-cooked on dum with saffron, caramelized onions, and spiced chicken." },
  { id: 2, name: "Royal Veg Zafrani Biryani", category: "Biryani", price: 249, rating: "4.7", time: "25 mins", veg: true, image: "uploads/royal-veg-zafrani-biryani.jpg", description: "Aromatic long-grain basmati layered with garden vegetables, cashews, mint, and raita." },
  { id: 3, name: "Classic Margherita Pizza", category: "Pizza", price: 279, rating: "4.8", time: "25 mins", veg: true, image: "uploads/classic-margherita-pizza.jpg", description: "Hand-stretched sourdough crust topped with San Marzano tomato sauce, mozzarella, and fresh basil." },
  { id: 4, name: "Wood-Fired Pepperoni Feast", category: "Pizza", price: 369, rating: "4.8", time: "28 mins", veg: false, image: "uploads/wood-fired-pepperoni-feast.jpg", description: "Crisp golden crust layered with smoky chicken pepperoni, extra mozzarella, and oregano." },
  { id: 5, name: "Garden Veggie Supreme Pizza", category: "Pizza", price: 319, rating: "4.6", time: "25 mins", veg: true, image: "uploads/garden-veggie-supreme-pizza.jpg", description: "Loaded with roasted bell peppers, olives, sweet corn, mushrooms, and melted cheddar." },
  { id: 6, name: "Signature Smash Cheeseburger", category: "Burger", price: 199, rating: "4.7", time: "20 mins", veg: false, image: "uploads/signature-smash-cheeseburger.jpg", description: "Juicy grilled patty, double cheddar melt, crisp iceberg lettuce, and smoky house sauce." },
  { id: 7, name: "Double Decker Crispy Burger", category: "Burger", price: 239, rating: "4.8", time: "22 mins", veg: false, image: "uploads/double-decker-crispy-burger.jpg", description: "Two seasoned patties stacked with caramelized onions, jalapenos, and toasted brioche bun." },
  { id: 8, name: "Herbed Paneer Crunch Burger", category: "Burger", price: 179, rating: "4.6", time: "18 mins", veg: true, image: "uploads/herbed-paneer-crunch-burger.jpg", description: "Crispy golden paneer fillet paired with mint mayo, tomatoes, and pickled gherkins." },
  { id: 9, name: "Grand Maharaja Indian Thali", category: "Indian Meals", price: 329, rating: "4.9", time: "30 mins", veg: true, image: "uploads/grand-maharaja-indian-thali.jpg", description: "Complete Indian meal with paneer curry, dal makhani, jeera rice, 2 butter naans, salad & sweet." },
  { id: 10, name: "Paneer Butter Masala & Naan", category: "Indian Meals", price: 269, rating: "4.8", time: "25 mins", veg: true, image: "uploads/paneer-butter-masala-and-naan.jpg", description: "Velvety tomato-cashew gravy simmered with soft cottage cheese cubes and two garlic naans." },
  { id: 11, name: "Old Delhi Butter Chicken Bowl", category: "Indian Meals", price: 299, rating: "4.9", time: "28 mins", veg: false, image: "uploads/old-delhi-butter-chicken-bowl.jpg", description: "Tandoor-charred chicken simmered in rich makhani gravy, served with fragrant jeera rice." },
  { id: 12, name: "Belgian Chocolate Fudge Cake", category: "Desserts", price: 169, rating: "4.9", time: "15 mins", veg: true, image: "uploads/belgian-chocolate-fudge-cake.jpg", description: "Decadent dark chocolate sponge layered with silky ganache and warm chocolate drizzle." },
  { id: 13, name: "Artisan Gelato Trio Sundae", category: "Desserts", price: 149, rating: "4.7", time: "15 mins", veg: true, image: "uploads/artisan-gelato-trio-sundae.jpg", description: "Three scoops of velvety vanilla, chocolate, and berry ice cream topped with roasted nuts." },
  { id: 14, name: "Caramel Cold Brew Coffee", category: "Beverages", price: 139, rating: "4.8", time: "12 mins", veg: true, image: "uploads/caramel-cold-brew-coffee.jpg", description: "Slow-steeped 18-hour cold brew poured over ice with creamy milk and caramel swirl." },
  { id: 15, name: "Roasted Hazelnut Cappuccino", category: "Beverages", price: 129, rating: "4.7", time: "12 mins", veg: true, image: "uploads/roasted-hazelnut-cappuccino.jpg", description: "Freshly pulled espresso balanced with velvety steamed microfoam and roasted hazelnut." }
];

// The customer menu is loaded from MySQL.
// MENU_CATALOG only supplies old descriptions and images.
let ACTIVE_MENU_CATALOG = MENU_CATALOG;

const CUSTOMER_ACCOUNTS_KEY = "spiceCrustCustomers";
const CURRENT_CUSTOMER_KEY = "spiceCrustCurrentCustomer";
const CUSTOMER_CART_KEY = "spiceCrustCart";
const SELECTED_ORDER_ITEM_KEY = "selectedOrderItemId";
const DEMO_ORDERS_KEY = "spiceCrustDemoOrders";
const ADMIN_SESSION_KEY = "spiceCrustAdminSession";
const MENU_CATALOG_UPDATE_KEY = "spiceCrustMenuCatalogUpdated";

document.addEventListener("click", (event) => {
  const clickedElement = event.target instanceof Element ? event.target : null;
  const toggleButton = clickedElement ? clickedElement.closest("[data-password-toggle]") : null;
  if (!toggleButton) return;

  const wrapper = toggleButton.closest(".password-input-wrap");
  const passwordInput = wrapper ? wrapper.querySelector("input") : null;
  const icon = toggleButton.querySelector("i");
  if (!passwordInput || !icon) return;

  const isVisible = passwordInput.type === "password";
  passwordInput.type = isVisible ? "text" : "password";
  toggleButton.setAttribute("aria-label", isVisible ? "Hide password" : "Show password");
  toggleButton.setAttribute("title", isVisible ? "Hide password" : "Show password");
  toggleButton.setAttribute("aria-pressed", String(isVisible));
  icon.classList.toggle("bi-eye", !isVisible);
  icon.classList.toggle("bi-eye-slash", isVisible);
});

const ORDER_STATUSES = ["Pending", "Confirmed", "Preparing", "Delivered", "Cancelled"];

const ORDER_STATUS_STYLES = {
  Pending: { className: "status-pending", icon: "bi-hourglass-split" },
  Confirmed: { className: "status-confirmed", icon: "bi-check-circle" },
  Preparing: { className: "status-preparing", icon: "bi-fire" },
  Delivered: { className: "status-delivered", icon: "bi-check-circle-fill" },
  Cancelled: { className: "status-cancelled", icon: "bi-x-circle-fill" }
};

/* ---------- Storage Helpers ---------- */

function getStoredArray(key) {
  try {
    const value = JSON.parse(localStorage.getItem(key) || "[]");
    return Array.isArray(value) ? value : [];
  } catch (error) {
    return [];
  }
}

function getCurrentCustomer() {
  try {
    const customer = JSON.parse(localStorage.getItem(CURRENT_CUSTOMER_KEY) || "null");

    if (
      customer &&
      typeof customer.accountId === "string" &&
      typeof customer.name === "string" &&
      typeof customer.phone === "string" &&
      typeof customer.email === "string"
    ) {
      return customer;
    }
  } catch (error) {
    return null;
  }

  return null;
}

function getAdminSession() {
  try {
    const session = JSON.parse(localStorage.getItem(ADMIN_SESSION_KEY) || "null");

    if (session && session.adminId === "spiceCrustAdmin") {
      return session;
    }
  } catch (error) {
    return null;
  }

  return null;
}

function requireAdminSession() {
  if (getAdminSession()) return true;

  window.location.replace("index.php");
  return false;
}

function createCustomerSession(customer) {
  return {
    accountId: customer.accountId,
    customerNumber: Number(customer.customerNumber) || 0,
    name: customer.name,
    phone: customer.phone,
    email: customer.email
  };
}

function escapeHtml(value) {
  return String(value).replace(/[&<>"']/g, (character) => {
    const entities = {
      "&": "&amp;",
      "<": "&lt;",
      ">": "&gt;",
      '"': "&quot;",
      "'": "&#39;"
    };

    return entities[character];
  });
}

/* ---------- Load Menu Items from MySQL ---------- */

async function loadMenuCatalogFromDatabase() {
  try {
    const response = await fetch("admin-menu-data.php", {
      method: "GET",
      headers: {
        "Accept": "application/json"
      },
      cache: "no-store"
    });

    if (!response.ok) {
      throw new Error(`Menu request failed: ${response.status}`);
    }

    const result = await response.json();

    if (!result.success || !Array.isArray(result.items)) {
      throw new Error(result.message || "Invalid menu response.");
    }

    ACTIVE_MENU_CATALOG = result.items.map((item) => {
      const id = String(item.id);

      const itemNumberMatch = id.match(/[0-9]+$/);
      const itemNumber = itemNumberMatch ? Number(itemNumberMatch[0]) : null;
      const oldItem = itemNumber
        ? MENU_CATALOG.find((existingItem) => existingItem.id === itemNumber)
        : null;

      return {
        id,
        name: String(item.name || ""),
        category: String(item.category || "Other"),
        price: Number(item.price) || 0,
        image: item.image || oldItem?.image || "images/food-fallback.svg",
        description: String(item.description || "").trim() ||
          oldItem?.description ||
          "Freshly prepared with quality ingredients.",
        rating: oldItem?.rating || "New",
        time: oldItem?.time || "30 mins",
        veg: oldItem ? oldItem.veg : null,
        available: Number(item.available) === 1
      };
    });

    console.log("Menu loaded from MySQL:", ACTIVE_MENU_CATALOG);

    return true;

  } catch (error) {
    console.error("Database menu loading error:", error);

    ACTIVE_MENU_CATALOG = [];

    return false;
  }
}

/* ---------- Customer and Admin Navigation ---------- */

function initCustomerNavbar() {
  const loginLink = document.getElementById("customerLoginNavItem");
  const accountNav = document.getElementById("customerAccountNavItem");
  const customerName = document.getElementById("customerNavName");
  const logoutButton = document.getElementById("customerLogoutButton");

  if (!loginLink || !accountNav || !customerName || !logoutButton) return;

  const customer = getCurrentCustomer();

  if (customer) {
    loginLink.classList.add("d-none");
    accountNav.classList.remove("d-none");
    customerName.textContent = customer.name;
    logoutButton.addEventListener("click", logoutCustomer);
  } else {
    loginLink.classList.remove("d-none");
    accountNav.classList.add("d-none");
  }
}

async function logoutCustomer() {
  try {
    const formData = new FormData();
    formData.append("action", "logout");

    const response = await fetch("auth-api.php", {
      method: "POST",
      body: formData,
      headers: { "Accept": "application/json" },
      cache: "no-store"
    });
    const result = await response.json();

    if (!response.ok || !result.success) {
      throw new Error(result.message || "Could not log out. Please try again.");
    }
  } catch (error) {
    console.error("Customer logout error:", error);
    window.alert(error.message || "Could not log out. Please try again.");
    return;
  }

  localStorage.removeItem(CUSTOMER_CART_KEY);
  localStorage.removeItem(SELECTED_ORDER_ITEM_KEY);
  localStorage.removeItem(CURRENT_CUSTOMER_KEY);
  updateCartBadges();
  window.location.replace("index.php");
}

function logoutAdmin() {
  localStorage.removeItem(ADMIN_SESSION_KEY);
  window.location.replace("logout.php");
}

function getCustomerPostAuthDestination() {
  const returnTo = new URLSearchParams(window.location.search).get("returnTo");

  return returnTo === "order.php" ? "order.php" : "my-orders.php";
}

function getCustomerLoginUrl() {
  return "login.php?returnTo=order.php&reason=authRequired";
}

window.addEventListener("pageshow", async (event) => {
  if (!event.persisted) return;

  const protectedPage = window.location.pathname.split("/").pop();
  if (!["order.php", "my-orders.php"].includes(protectedPage)) return;

  document.documentElement.style.visibility = "hidden";

  try {
    const response = await fetch("auth-api.php?action=session", {
      credentials: "same-origin",
      cache: "no-store",
      headers: { "Accept": "application/json" }
    });
    const session = await response.json();

    if (!response.ok || !session.authenticated) {
      const returnTo = protectedPage === "order.php" ? "order.php" : "my-orders.php";
      window.location.replace(
        `login.php?returnTo=${encodeURIComponent(returnTo)}&reason=authRequired`
      );
      return;
    }
  } catch (error) {
    console.error("Customer session revalidation failed:", error);
    const returnTo = protectedPage === "order.php" ? "order.php" : "my-orders.php";
    window.location.replace(
      `login.php?returnTo=${encodeURIComponent(returnTo)}&reason=authRequired`
    );
    return;
  }

  document.documentElement.style.visibility = "";
});

function getOrderStatus(status) {
  return ORDER_STATUSES.includes(status) ? status : "Pending";
}

function renderOrderStatusBadge(status) {
  const validStatus = getOrderStatus(status);
  const style = ORDER_STATUS_STYLES[validStatus];

  return `<span class="status-badge ${style.className}"><i class="bi ${style.icon}"></i>${validStatus}</span>`;
}

/* ---------- Cart Helpers ---------- */

function getCart() {
  try {
    const storedCart = JSON.parse(localStorage.getItem(CUSTOMER_CART_KEY) || "[]");

    if (!Array.isArray(storedCart)) return [];

    return storedCart.reduce((cart, storedItem) => {
      const menuItem = ACTIVE_MENU_CATALOG.find(
        (item) =>
          String(item.id) === String(storedItem.id) &&
          item.available !== false
      );

      const quantity = Number(storedItem.qty);

      if (!menuItem || !Number.isInteger(quantity) || quantity < 1) {
        return cart;
      }

      const existing = cart.find((item) => item.id === menuItem.id);

      if (existing) {
        existing.qty = Math.min(25, existing.qty + quantity);
      } else {
        cart.push({
          id: menuItem.id,
          name: menuItem.name,
          price: menuItem.price,
          qty: Math.min(25, quantity)
        });
      }

      return cart;
    }, []);
  } catch (error) {
    return [];
  }
}

function saveCart(cart) {
  localStorage.setItem(CUSTOMER_CART_KEY, JSON.stringify(cart));
  updateCartBadges();
}

function formatMoney(value) {
  return `₹${Number(value || 0).toFixed(2)}`;
}

function updateCartBadges() {
  const cart = getCart();
  const totalCount = cart.reduce((sum, item) => sum + item.qty, 0);

  document.querySelectorAll(".cart-count-badge").forEach((badge) => {
    badge.textContent = totalCount;
    badge.classList.toggle("d-none", totalCount === 0);
  });
}

/* ---------- Toast Message ---------- */

function showToast(message) {
  let container = document.getElementById("toastContainer");

  if (!container) {
    container = document.createElement("div");
    container.id = "toastContainer";
    container.className = "toast-container position-fixed bottom-0 end-0 p-3";
    container.style.zIndex = "1080";
    document.body.appendChild(container);
  }

  const toastEl = document.createElement("div");
  toastEl.className = "toast align-items-center text-bg-dark border-0 rounded-4 shadow";

  toastEl.setAttribute("role", "alert");

  toastEl.innerHTML = `
    <div class="d-flex">
      <div class="toast-body d-flex align-items-center gap-2">
        <i class="bi bi-check-circle-fill text-warning"></i>
        <span>${message}</span>
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto"
        data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  `;

  container.appendChild(toastEl);

  if (window.bootstrap && bootstrap.Toast) {
    const toast = new bootstrap.Toast(toastEl, { delay: 2600 });
    toast.show();

    toastEl.addEventListener("hidden.bs.toast", () => toastEl.remove());
  }
}

/* ---------- Add Item to Cart ---------- */

function addItemToCart(itemId) {
  const item = ACTIVE_MENU_CATALOG.find(
    (menuItem) =>
      String(menuItem.id) === String(itemId) &&
      menuItem.available !== false
  );

  if (!item) {
    showToast("This item is currently unavailable.");
    return;
  }

  const cart = getCart();
  const existing = cart.find((cartItem) => cartItem.id === item.id);

  if (existing) {
    if (existing.qty >= 25) {
      showToast(`Maximum quantity reached for ${escapeHtml(item.name)}.`);
      return;
    }

    existing.qty += 1;
  } else {
    cart.push({
      id: item.id,
      name: item.name,
      price: item.price,
      qty: 1
    });
  }

  localStorage.setItem(SELECTED_ORDER_ITEM_KEY, String(item.id));
  saveCart(cart);

  showToast(`${escapeHtml(item.name)} added to cart successfully!`);
}

/* ---------- Copy Coupon Code Helper ---------- */

function copyCoupon(code) {
  if (navigator.clipboard && navigator.clipboard.writeText) {
    navigator.clipboard.writeText(code).catch(() => {});
  }

  showToast(`Coupon code <strong>${escapeHtml(code)}</strong> copied! Apply on checkout.`);
}

/* ---------- Menu Page Rendering and Filtering ---------- */

function initMenuPage() {
  const menuGrid = document.getElementById("menuGrid");

  if (!menuGrid) return;

  const searchInput = document.getElementById("menuSearchInput");
  const emptyState = document.getElementById("menuEmptyState");
  const resultCounter = document.getElementById("menuResultCount");

  const filterContainer = document.querySelector(
    ".category-filter-btn"
  )?.parentElement;

  let filterBtns = document.querySelectorAll(".category-filter-btn");

  const params = new URLSearchParams(window.location.search);
  let activeCategory = params.get("category") || "All";

  function syncActiveButton() {
    filterBtns.forEach((btn) => {
      const category = btn.getAttribute("data-category");

      btn.classList.toggle(
        "active",
        category.toLowerCase() === activeCategory.toLowerCase()
      );
    });
  }

  function createCategoryFilters() {
    if (!filterContainer) return;

    const existingCategories = Array.from(
      filterContainer.querySelectorAll(".category-filter-btn")
    ).map((btn) => btn.getAttribute("data-category").toLowerCase());

    const databaseCategories = [
      ...new Set(
        ACTIVE_MENU_CATALOG
          .filter((item) => item.available !== false)
          .map((item) => item.category)
          .filter(Boolean)
      )
    ];

    databaseCategories.forEach((category) => {
      if (existingCategories.includes(category.toLowerCase())) return;

      const button = document.createElement("button");

      button.type = "button";
      button.className = "filter-pill category-filter-btn";
      button.setAttribute("data-category", category);
      button.textContent = category;

      filterContainer.appendChild(button);
    });

    filterBtns = document.querySelectorAll(".category-filter-btn");

    filterBtns.forEach((btn) => {
      btn.addEventListener("click", () => {
        activeCategory = btn.getAttribute("data-category");
        syncActiveButton();
        renderMenu();
      });
    });
  }

  function renderMenu() {
    const query = (searchInput ? searchInput.value : "").trim().toLowerCase();

    const availableItems = ACTIVE_MENU_CATALOG.filter(
      (item) => item.available !== false
    );

    const filtered = availableItems.filter((item) => {
      const matchCategory =
        activeCategory === "All" ||
        item.category.toLowerCase() === activeCategory.toLowerCase();

      const matchQuery =
        !query ||
        item.name.toLowerCase().includes(query) ||
        item.description.toLowerCase().includes(query) ||
        item.category.toLowerCase().includes(query);

      return matchCategory && matchQuery;
    });

    if (resultCounter) {
      resultCounter.textContent =
        `Showing ${filtered.length} delicious ${filtered.length === 1 ? "dish" : "dishes"}`;
    }

    if (filtered.length === 0) {
      menuGrid.innerHTML = "";

      if (emptyState) emptyState.classList.remove("d-none");

      return;
    }

    if (emptyState) emptyState.classList.add("d-none");

    menuGrid.innerHTML = filtered.map((item) => `
      <div class="col">
        <div class="food-card">
          <div class="food-img-wrapper">
            <img src="${escapeHtml(item.image)}"
              alt="${escapeHtml(item.name)}" loading="lazy"
              onerror="this.src='images/food-fallback.svg'">

            <span class="food-badge-top">${escapeHtml(item.category)}</span>

            <span class="food-rating-badge">
              <i class="bi bi-star-fill text-warning me-1"></i>${escapeHtml(item.rating)}
            </span>
          </div>

          <div class="food-card-body">
            <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
              <h5 class="fw-bold mb-0 fs-5">${escapeHtml(item.name)}</h5>

              ${
                item.veg === null
                  ? ""
                  : `<span class="diet-dot ${item.veg ? "" : "non-veg"} mt-1"
                      title="${item.veg ? "Vegetarian" : "Non-Vegetarian"}"></span>`
              }
            </div>

            <p class="text-muted small mb-3 flex-grow-1">
              ${escapeHtml(item.description)}
            </p>

            <div class="d-flex align-items-center justify-content-between pt-2 border-top border-light-subtle">
              <div>
                <span class="food-price">₹${Number(item.price).toFixed(2)}</span>
                <small class="d-block text-muted">
                  <i class="bi bi-clock me-1"></i>${escapeHtml(item.time)}
                </small>
              </div>

              <div class="d-flex gap-2">
                <button type="button" class="btn btn-brand btn-sm px-3"
                  onclick="addItemToCart('${escapeHtml(item.id)}')">
                  <i class="bi bi-cart-plus me-1"></i>Add to Cart
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    `).join("");
  }

  // Attach events to the category buttons already in menu.php.
  filterBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
      activeCategory = btn.getAttribute("data-category");
      syncActiveButton();
      renderMenu();
    });
  });

  if (searchInput) {
    searchInput.addEventListener("input", renderMenu);
  }

  window.addEventListener("storage", (event) => {
    if (event.key !== MENU_CATALOG_UPDATE_KEY) return;

    loadMenuCatalogFromDatabase().then((loaded) => {
      if (loaded) {
        renderMenu();
      } else {
        showToast("The menu update could not be loaded. Please refresh the page.");
      }
    });
  });

  createCategoryFilters();
  syncActiveButton();
  renderMenu();
}

/* ---------- Order Page Calculation and Submission ---------- */

function initOrderPage() {
  const orderForm = document.getElementById("foodOrderForm");

  if (!orderForm) return;

  const currentCustomer = getCurrentCustomer();

  if (!currentCustomer) {
    window.location.replace(getCustomerLoginUrl());
    return;
  }

  const cartItemsBody = document.getElementById("orderCartItems");
  const cartItemsInputs = document.getElementById("orderItemsHiddenInputs");
  const emptyCartMessage = document.getElementById("emptyCartMessage");
  const cartFormContent = orderForm;
  const cartItemCount = document.getElementById("cartItemCount");
  const cartItemSubtotalDisplay = document.getElementById("cartItemSubtotalDisplay");
  const cartDeliveryFeeDisplay = document.getElementById("cartDeliveryFeeDisplay");
  const cartGstDisplay = document.getElementById("cartGstDisplay");
  const cartPlatformFeeDisplay = document.getElementById("cartPlatformFeeDisplay");
  const cartTotalDisplay = document.getElementById("cartTotalDisplay");
  const deliveryFeeAmount = Number(orderForm.dataset.deliveryFee);
  const gstRatePercent = Number(orderForm.dataset.gstRate);
  const platformFeeAmount = Number(orderForm.dataset.platformFee);

  const customerNameInput = document.getElementById("customerName");
  const customerEmailInput = document.getElementById("customerEmail");
  const customerPhoneInput = document.getElementById("customerPhone");

  if (!customerNameInput.value) customerNameInput.value = currentCustomer.name;
  if (!customerEmailInput.value) customerEmailInput.value = currentCustomer.email;
  if (!customerPhoneInput.value) customerPhoneInput.value = currentCustomer.phone;

  function renderCart(cart) {
    const itemSubtotal = cart.reduce((sum, item) => sum + item.price * item.qty, 0);
    const hasItems = cart.length > 0;
    const deliveryFee = hasItems ? deliveryFeeAmount : 0;
    const gstAmount = hasItems ? Math.round(itemSubtotal * gstRatePercent) / 100 : 0;
    const platformFee = hasItems ? platformFeeAmount : 0;
    const total = itemSubtotal + deliveryFee + gstAmount + platformFee;

    cartItemsBody.innerHTML = cart.map((cartItem) => {
      const item = ACTIVE_MENU_CATALOG.find(
        (menuItem) => String(menuItem.id) === String(cartItem.id)
      );

      if (!item) return "";

      return `
        <tr>
          <td>
            <div class="d-flex align-items-center gap-2">
              <img src="${escapeHtml(item.image || "images/food-fallback.svg")}"
                alt="${escapeHtml(item.name)}"
                class="rounded-3 object-fit-cover"
                width="54"
                height="54"
                onerror="this.src='images/food-fallback.svg'">
              <span class="fw-semibold">${escapeHtml(item.name)}</span>
            </div>
          </td>
          <td>${formatMoney(item.price)}</td>
          <td>
            <div class="input-group input-group-sm flex-nowrap" style="max-width: 128px;">
              <button type="button" class="btn btn-outline-secondary"
                data-cart-action="decrease" data-item-id="${item.id}"
                aria-label="Decrease ${escapeHtml(item.name)} quantity">-</button>
              <span class="form-control text-center px-2" aria-live="polite">${cartItem.qty}</span>
              <button type="button" class="btn btn-outline-secondary"
                data-cart-action="increase" data-item-id="${item.id}"
                aria-label="Increase ${escapeHtml(item.name)} quantity">+</button>
            </div>
          </td>
          <td class="fw-bold">${formatMoney(item.price * cartItem.qty)}</td>
          <td class="text-end">
            <button type="button" class="btn btn-sm btn-outline-danger"
              data-cart-action="remove" data-item-id="${item.id}"
              aria-label="Remove ${escapeHtml(item.name)} from cart">
              <i class="bi bi-trash" aria-hidden="true"></i><span class="visually-hidden">Remove</span>
            </button>
          </td>
        </tr>
      `;
    }).join("");

    cartItemsInputs.innerHTML = cart.map((item, index) => `
      <input type="hidden" name="items[${index}][id]" value="${item.id}">
      <input type="hidden" name="items[${index}][quantity]" value="${item.qty}">
    `).join("");

    cartItemCount.textContent = String(
      cart.reduce((count, item) => count + item.qty, 0)
    );

    cartItemSubtotalDisplay.textContent = formatMoney(itemSubtotal);
    cartDeliveryFeeDisplay.textContent = formatMoney(deliveryFee);
    cartGstDisplay.textContent = formatMoney(gstAmount);
    cartPlatformFeeDisplay.textContent = formatMoney(platformFee);
    cartTotalDisplay.textContent = formatMoney(total);

    cartFormContent.classList.toggle("d-none", cart.length === 0);
    emptyCartMessage.classList.toggle("d-none", cart.length > 0);
  }

  cartItemsBody.addEventListener("click", (event) => {
    const button = event.target.closest("[data-cart-action]");
    if (!button) return;

    const itemId = String(button.dataset.itemId);
    const action = button.dataset.cartAction;
    const cart = getCart();
    const item = cart.find((cartItem) => cartItem.id === itemId);

    if (!item) return;

    if (action === "increase") {
      if (item.qty >= 25) {
        showToast("A maximum of 25 of each item can be ordered.");
        return;
      }

      item.qty += 1;

    } else if (action === "decrease") {
      if (item.qty <= 1) return;
      item.qty -= 1;

    } else if (action === "remove") {
      const updatedCart = cart.filter((cartItem) => cartItem.id !== itemId);

      saveCart(updatedCart);
      renderCart(updatedCart);
      return;

    } else {
      return;
    }

    saveCart(cart);
    renderCart(cart);
  });

  const cart = getCart();
  saveCart(cart);
  renderCart(cart);

  orderForm.addEventListener("submit", (event) => {
    if (!orderForm.checkValidity()) {
      event.preventDefault();
      orderForm.classList.add("was-validated");
      return;
    }

    if (getCart().length === 0) {
      event.preventDefault();
      showToast("Your cart is empty. Add items from the menu first.");
    }
  });

  const dummyPaymentModalElement = document.getElementById("dummyPaymentModal");
  const pendingPaymentOrderId = document.getElementById("pendingPaymentOrderId");

  if (dummyPaymentModalElement) {
    let selectedPaymentMethod = "Credit Card";

    const methodButtons = dummyPaymentModalElement.querySelectorAll("[data-payment-method]");
    const cardFields = document.getElementById("cardPaymentFields");
    const upiFields = document.getElementById("upiPaymentFields");
    const failureAlert = document.getElementById("paymentFailureAlert");
    const payNowButton = document.getElementById("payNowButton");

    methodButtons.forEach((button) => {
      button.addEventListener("click", () => {
        selectedPaymentMethod = button.dataset.paymentMethod;

        methodButtons.forEach((option) => option.classList.remove("active"));
        button.classList.add("active");

        cardFields.classList.toggle("d-none", selectedPaymentMethod === "UPI");
        upiFields.classList.toggle("d-none", selectedPaymentMethod !== "UPI");
        failureAlert.classList.add("d-none");
      });
    });

    function demoCardNumberValid(cardNumber) {
      const value = String(cardNumber);
      return value.length === 16 && /^[0-9]{16}$/.test(value);
    }

    function showPaymentFailure(message) {
      failureAlert.textContent = message;
      failureAlert.classList.remove("d-none");
    }

    if (payNowButton) {
      payNowButton.addEventListener("click", async () => {
        if (!pendingPaymentOrderId) {
          showPaymentFailure("Order information is unavailable. Please retry placing the order.");
          return;
        }

        failureAlert.classList.add("d-none");

        const formData = new FormData();
        formData.append("order_id", pendingPaymentOrderId.value);
        formData.append("payment_method", selectedPaymentMethod);
        formData.append(
          "csrf_token",
          document.getElementById("paymentCsrfToken")?.value || ""
        );

        if (selectedPaymentMethod === "UPI") {
          const upiId = document.getElementById("demoUpiId").value.trim();
          const upiPattern = /^[a-zA-Z0-9._-]{2,64}@[a-zA-Z][a-zA-Z0-9]{2,}$/;

          if (!upiPattern.test(upiId)) {
            showPaymentFailure("Enter a valid UPI ID in the format username@bank.");
            return;
          }

          formData.append("upi_id", upiId);

        } else {
          const cardholderName = document.getElementById("demoCardholderName").value.trim();
          const cardNumber = document.getElementById("demoCardNumber").value;
          const expiryMonth = document.getElementById("demoExpiryMonth").value;
          const expiryYear = document.getElementById("demoExpiryYear").value;
          const cvv = document.getElementById("demoCvv").value;

          if (!cardholderName) {
            showPaymentFailure("Cardholder name is required.");
            return;
          }

          if (!demoCardNumberValid(cardNumber)) {
            showPaymentFailure("Enter a valid looking card number");
            return;
          }

          if (!expiryMonth || !expiryYear) {
            showPaymentFailure("Enter a valid expiry month and year.");
            return;
          }

          const now = new Date();
          const month = Number(expiryMonth);
          const year = Number(expiryYear);

          if (
            year < now.getFullYear() ||
            (year === now.getFullYear() && month < now.getMonth() + 1)
          ) {
            showPaymentFailure("The card expiry date is in the past.");
            return;
          }

          if (!/^[0-9]{3}$/.test(cvv)) {
            showPaymentFailure("CVV must contain exactly 3 digits.");
            return;
          }

          formData.append("cardholder_name", cardholderName);
          formData.append("card_number", cardNumber);
          formData.append("expiry_month", expiryMonth);
          formData.append("expiry_year", expiryYear);
          formData.append("cvv", cvv);
        }

        payNowButton.disabled = true;
        payNowButton.innerHTML =
          '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Processing Demo Payment...';

        try {
          const response = await fetch("process-payment.php", {
            method: "POST",
            body: formData,
            headers: { "Accept": "application/json" },
            cache: "no-store"
          });

          const result = await response.json();

          if (!response.ok || !result.success) {
            throw new Error(result.message || "The payment simulation failed.");
          }

          document.getElementById("paymentFormSection").classList.add("d-none");
          document.getElementById("paymentSuccessSection").classList.remove("d-none");
          document.getElementById("paymentSuccessOrderId").textContent =
            result.order_id;
          document.getElementById("paymentSuccessTransaction").textContent =
            result.transaction_reference;
          document.getElementById("paymentSuccessMethod").textContent =
            result.payment_method;
          document.getElementById("paymentSuccessAmount").textContent =
            `₹${result.amount_paid}`;
          document.getElementById("paymentSuccessDate").textContent =
            result.paid_at;

          ["demoCardholderName", "demoCardNumber", "demoCvv", "demoUpiId"].forEach((id) => {
            const field = document.getElementById(id);
            if (field) field.value = "";
          });

          document.getElementById("demoExpiryMonth").value = "";
          document.getElementById("demoExpiryYear").value = "";

          localStorage.removeItem(CUSTOMER_CART_KEY);
          localStorage.removeItem(SELECTED_ORDER_ITEM_KEY);
          updateCartBadges();

        } catch (error) {
          showPaymentFailure(error.message || "The payment simulation failed. Please retry.");

        } finally {
          payNowButton.disabled = false;
          payNowButton.innerHTML =
            '<i class="bi bi-lock-fill me-2"></i>Pay Now (Demo)';
        }
      });
    }

    if (pendingPaymentOrderId && window.bootstrap) {
      const paymentModal = bootstrap.Modal.getOrCreateInstance(dummyPaymentModalElement);
      paymentModal.show();
    }
  }
}

/* ---------- My Orders Page (Database) ---------- */

async function initMyOrdersPage() {
  const tableBody = document.getElementById("ordersTableBody");

  if (!tableBody) return;

  const customer = getCurrentCustomer();

  if (!customer) {
    window.location.replace("login.php");
    return;
  }

  const customerName = document.getElementById("customerProfileName");
  const customerPhone = document.getElementById("customerProfilePhone");
  const customerId = document.getElementById("customerProfileId");

  if (customerName) customerName.textContent = customer.name;
  if (customerPhone) customerPhone.textContent = customer.phone;
  if (customerId) customerId.textContent = customer.accountId;

  const statusFilterBtns = document.querySelectorAll(".order-status-filter");

  const statusCounts = {
    Pending: document.getElementById("pendingOrderCount"),
    Preparing: document.getElementById("preparingOrderCount"),
    Delivered: document.getElementById("deliveredOrderCount"),
    Cancelled: document.getElementById("cancelledOrderCount")
  };

  const emptyMsg = document.getElementById("ordersEmptyMsg");
  const emptyText = document.getElementById("ordersEmptyText");
  const detailsModalElement = document.getElementById("orderDetailsModal");
  const detailsModal = window.bootstrap && detailsModalElement
    ? bootstrap.Modal.getOrCreateInstance(detailsModalElement)
    : null;
  const detailsBody = document.getElementById("orderDetailsBody");
  const cancelModalElement = document.getElementById("cancelOrderModal");
  const cancelModal = window.bootstrap && cancelModalElement
    ? bootstrap.Modal.getOrCreateInstance(cancelModalElement)
    : null;
  const cancelError = document.getElementById("cancelOrderError");
  const confirmCancelButton = document.getElementById("confirmOrderCancellation");

  let currentStatusFilter = "All";
  let customerOrders = [];
  let selectedOrderId = "";
  let viewingOrderId = "";

  tableBody.innerHTML = `
    <tr>
      <td colspan="7" class="text-center py-4 text-muted">
        <span class="spinner-border spinner-border-sm me-2" role="status"
          aria-hidden="true"></span>
        Loading your orders...
      </td>
    </tr>
  `;

  try {
    const response = await fetch(
      "get-my-orders.php",
      {
        method: "GET",
        headers: { "Accept": "application/json" },
        cache: "no-store"
      }
    );

    if (!response.ok) {
      throw new Error(`Request failed with status ${response.status}`);
    }

    const result = await response.json();

    if (!result.success || !Array.isArray(result.orders)) {
      throw new Error(result.message || "Invalid response from the server.");
    }

    customerOrders = result.orders.map((order) => ({
      orderId: order.order_id,
      customerName: order.customer_name || customer.name,
      customerPhone: order.customer_phone || customer.phone,
      foodItems: order.food_items || "No items",
      orderDate: order.order_date || "",
      totalAmount: formatMoney(order.grand_total),
      status: getOrderStatus(order.order_status)
    }));

  } catch (error) {
    console.error("My Orders database error:", error);

    tableBody.innerHTML = `
      <tr>
        <td colspan="7" class="text-center text-danger py-4">
          Unable to load your orders. Please refresh the page and try again.
        </td>
      </tr>
    `;

    if (emptyMsg) emptyMsg.classList.add("d-none");

    Object.values(statusCounts).forEach((element) => {
      if (element) element.textContent = "0";
    });

    return;
  }

  function updateStatusCounts() {
    ORDER_STATUSES.forEach((status) => {
      if (statusCounts[status]) {
        statusCounts[status].textContent = String(
          customerOrders.filter((order) => order.status === status).length
        );
      }
    });
  }

  function renderOrders() {
    tableBody.innerHTML = customerOrders.map((order) => {
      const canCancel = order.status === "Pending" || order.status === "Confirmed";
      return `
        <tr data-order-id="${escapeHtml(order.orderId)}" data-status="${escapeHtml(order.status)}">
          <td class="fw-bold">${escapeHtml(order.orderId)}</td>
          <td>
            <div class="fw-semibold">${escapeHtml(order.customerName)}</div>
            <small class="text-muted">${escapeHtml(order.customerPhone)}</small>
          </td>
          <td>${escapeHtml(order.foodItems)}</td>
          <td>${escapeHtml(order.orderDate)}</td>
          <td class="fw-bold">${escapeHtml(order.totalAmount)}</td>
          <td>${renderOrderStatusBadge(order.status)}</td>
          <td>
            <div class="order-action-buttons">
              <button type="button" class="order-action-view" data-order-action="view"
                data-order-id="${escapeHtml(order.orderId)}" aria-label="View order ${escapeHtml(order.orderId)}"
                title="View order details"><i class="bi bi-eye" aria-hidden="true"></i></button>
              ${canCancel ? `<button type="button" class="order-action-cancel" data-order-action="cancel"
                data-order-id="${escapeHtml(order.orderId)}">Cancel</button>` : ""}
            </div>
          </td>
        </tr>
      `;
    }).join("");
    updateStatusCounts();
    applyStatusFilter();
  }

  function applyStatusFilter() {
    const rows = tableBody.querySelectorAll("tr");
    let visibleCount = 0;

    rows.forEach((row) => {
      const rowStatus = row.getAttribute("data-status") || "";

      const show =
        currentStatusFilter === "All" ||
        rowStatus.toLowerCase() === currentStatusFilter.toLowerCase();

      row.classList.toggle("d-none", !show);

      if (show) visibleCount++;
    });

    if (emptyMsg) {
      emptyMsg.classList.toggle("d-none", visibleCount > 0);
    }

    if (emptyText && visibleCount === 0) {
      emptyText.textContent = customerOrders.length === 0
        ? "You haven't placed any orders yet."
        : "No orders match the selected status filter.";
    }
  }

    function renderOrderDetails(order) {
      const items = Array.isArray(order.items) ? order.items : [];
      const payments = Array.isArray(order.payments) ? order.payments : [];
      const imageFallback = "images/food-fallback.svg";
      const orderDate = order.created_at
        ? new Date(String(order.created_at).replace(" ", "T")).toLocaleString()
        : "—";
      const itemCards = items.length
        ? items.map((item) => {
          const imagePath = /^uploads\/[A-Za-z0-9._-]+$/.test(item.image || "")
            ? item.image
            : imageFallback;
          return `
            <article class="order-detail-item">
              <img src="${escapeHtml(imagePath)}" alt="${escapeHtml(item.item_name)}"
                onerror="this.onerror=null;this.src='${imageFallback}'">
              <div class="order-detail-item-info">
                <h3>${escapeHtml(item.item_name)}</h3>
                <p class="text-muted mb-1">${escapeHtml(item.quantity)} × ${escapeHtml(formatMoney(item.unit_price))}</p>
                <strong>${escapeHtml(formatMoney(item.line_total))}</strong>
              </div>
            </article>
          `;
        }).join("")
        : '<p class="text-muted mb-0">No items were found for this order.</p>';
      const paymentDetails = payments.length
        ? payments.map((payment) => `
          <div class="order-payment-row">
            <span>${escapeHtml(payment.payment_method)} · ${escapeHtml(payment.payment_status)}</span>
            <span>${escapeHtml(formatMoney(payment.payment_amount))}</span>
            ${payment.payment_reference ? `<small class="text-muted w-100">Reference: ${escapeHtml(payment.payment_reference)}</small>` : ""}
            ${payment.paid_at ? `<small class="text-muted w-100">Paid ${escapeHtml(payment.paid_at)}</small>` : ""}
          </div>
        `).join("")
        : '<p class="text-muted mb-0">No payment record is available.</p>';

      detailsBody.innerHTML = `
        <div class="order-detail-summary">
          <div><small>Order ID</small><strong>${escapeHtml(order.order_id)}</strong></div>
          <div><small>Order date</small><strong>${escapeHtml(orderDate)}</strong></div>
          <div><small>Current status</small>${renderOrderStatusBadge(order.order_status)}</div>
        </div>
        <div class="order-detail-section">
          <h3>Customer &amp; delivery</h3>
          <p class="mb-1"><strong>${escapeHtml(order.customer_name)}</strong></p>
          <p class="text-muted mb-1">${escapeHtml(order.customer_email)} · ${escapeHtml(order.customer_phone)}</p>
          <p class="mb-0">${escapeHtml(order.delivery_address)}</p>
        </div>
        <div class="order-detail-section">
          <h3>Items in this order</h3>
          <div class="order-detail-items">${itemCards}</div>
        </div>
        <div class="order-detail-section">
          <h3>Payment information</h3>
          ${paymentDetails}
        </div>
        <div class="order-detail-section order-totals">
          <div><span>Subtotal</span><strong>${escapeHtml(formatMoney(order.subtotal))}</strong></div>
          <div><span>Delivery fee</span><strong>${escapeHtml(formatMoney(order.delivery_fee))}</strong></div>
          <div><span>GST</span><strong>${escapeHtml(formatMoney(order.gst_amount))}</strong></div>
          <div><span>Platform fee</span><strong>${escapeHtml(formatMoney(order.platform_fee))}</strong></div>
          <div class="order-grand-total"><span>Final total</span><strong>${escapeHtml(formatMoney(order.grand_total))}</strong></div>
        </div>
      `;
    }

    tableBody.addEventListener("click", async (event) => {
      const target = event.target instanceof Element ? event.target.closest("[data-order-action]") : null;
      if (!target) return;
      const orderId = target.getAttribute("data-order-id");
      if (!orderId) return;

      if (target.getAttribute("data-order-action") === "cancel") {
        selectedOrderId = orderId;
        if (cancelError) {
          cancelError.textContent = "";
          cancelError.classList.add("d-none");
        }
        if (cancelModal) cancelModal.show();
        return;
      }

      if (target.getAttribute("data-order-action") !== "view" || !detailsBody) return;
      viewingOrderId = orderId;
      detailsBody.innerHTML = '<div class="text-center py-5 text-muted"><span class="spinner-border spinner-border-sm me-2" role="status"></span>Loading order details…</div>';
      if (detailsModal) detailsModal.show();

      try {
        const response = await fetch(`get-order-details.php?order_id=${encodeURIComponent(orderId)}`, {
          method: "GET",
          headers: { "Accept": "application/json" },
          credentials: "same-origin",
          cache: "no-store"
        });
        const result = await response.json();
        if (!response.ok || !result.success || !result.order) {
          throw new Error(result.message || "Unable to load order details.");
        }
        if (viewingOrderId !== orderId) return;
        renderOrderDetails(result.order);
      } catch (error) {
        if (viewingOrderId !== orderId) return;
        console.error("Order details error:", error);
        detailsBody.innerHTML = `<div class="alert alert-danger mb-0">${escapeHtml(error.message || "Unable to load order details.")}</div>`;
      }
    });

    if (confirmCancelButton) {
      confirmCancelButton.addEventListener("click", async () => {
        if (!selectedOrderId) return;
        confirmCancelButton.disabled = true;
        if (cancelError) {
          cancelError.textContent = "";
          cancelError.classList.add("d-none");
        }

        try {
          const body = new URLSearchParams({
            order_id: selectedOrderId,
            csrf_token: window.MY_ORDERS_CSRF_TOKEN || ""
          });
          const response = await fetch("cancel-my-order.php", {
            method: "POST",
            headers: {
              "Accept": "application/json",
              "Content-Type": "application/x-www-form-urlencoded;charset=UTF-8"
            },
            credentials: "same-origin",
            body
          });
          const result = await response.json();
          if (!response.ok || !result.success) {
            throw new Error(result.message || "Unable to cancel this order.");
          }

          const order = customerOrders.find((customerOrder) => customerOrder.orderId === selectedOrderId);
          if (order) order.status = "Cancelled";
          renderOrders();
          if (cancelModal) cancelModal.hide();
        } catch (error) {
          console.error("Order cancellation error:", error);
          if (cancelError) {
            cancelError.textContent = error.message || "Unable to cancel this order.";
            cancelError.classList.remove("d-none");
          }
        } finally {
          confirmCancelButton.disabled = false;
        }
      });
    }

  statusFilterBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
      currentStatusFilter = btn.getAttribute("data-status") || "All";

      statusFilterBtns.forEach((button) => button.classList.remove("active"));

      btn.classList.add("active");
      applyStatusFilter();
    });
  });

  renderOrders();
}

/* ---------- Customer Login and Signup ---------- */

function showCustomerAuthMessage(element, message, isSuccess) {
  if (!element) return;

  element.textContent = message;

  element.classList.remove("d-none", "alert-success", "alert-danger");

  element.classList.add(isSuccess ? "alert-success" : "alert-danger");
}

function initCustomerLoginPage() {
  const form = document.getElementById("customerLoginForm");

  if (!form) return;

  const feedback = document.getElementById("customerLoginAlert");
  const query = new URLSearchParams(window.location.search);
  const signupLink = document.getElementById("customerSignupLink");

  if (signupLink && query.get("returnTo") === "order.php") {
    signupLink.href = "signup.php?returnTo=order.php";
  }

  if (query.get("reason") === "authRequired") {
    showCustomerAuthMessage(
      feedback,
      "Please login or create an account to place your order.",
      false
    );
  }

  form.addEventListener("submit", async (event) => {
    event.preventDefault();

    if (!form.checkValidity()) {
      form.classList.add("was-validated");
      return;
    }

    const email = document.getElementById("customerLoginEmail").value.trim().toLowerCase();
    const password = document.getElementById("customerLoginPassword").value;

    const submitButton = form.querySelector('[type="submit"]');
    submitButton.disabled = true;

    try {
      const formData = new FormData();
      formData.append("action", "login");
      formData.append("email", email);
      formData.append("password", password);

      const response = await fetch("auth-api.php", {
        method: "POST",
        body: formData,
        headers: { "Accept": "application/json" },
        cache: "no-store"
      });
      const result = await response.json();

      if (!response.ok || !result.success) {
        throw new Error(result.message || "Email or password is incorrect.");
      }

      localStorage.setItem(
        CURRENT_CUSTOMER_KEY,
        JSON.stringify(createCustomerSession(result.customer))
      );

      window.location.href = getCustomerPostAuthDestination();

    } catch (error) {
      showCustomerAuthMessage(feedback, error.message, false);

    } finally {
      submitButton.disabled = false;
    }
  });
}

function initCustomerSignupPage() {
  const form = document.getElementById("customerSignupForm");

  if (!form) return;

  const feedback = document.getElementById("customerSignupAlert");
  const query = new URLSearchParams(window.location.search);
  const loginLink = document.getElementById("customerSignupLoginLink");

  if (loginLink && query.get("returnTo") === "order.php") {
    loginLink.href = "login.php?returnTo=order.php";
  }

  if (query.get("reason") === "authRequired") {
    showCustomerAuthMessage(
      feedback,
      "Please login or create an account to place your order.",
      false
    );
  }

  form.addEventListener("submit", async (event) => {
    event.preventDefault();

    if (!form.checkValidity()) {
      form.classList.add("was-validated");
      return;
    }

    const name = document.getElementById("customerSignupName").value.trim();
    const phone = document.getElementById("customerSignupPhone").value.trim();
    const email = document.getElementById("customerSignupEmail").value.trim().toLowerCase();
    const password = document.getElementById("customerSignupPassword").value;
    const confirmPassword = document.getElementById("customerSignupConfirmPassword").value;

    if (password !== confirmPassword) {
      showCustomerAuthMessage(feedback, "Passwords do not match.", false);
      return;
    }

    if (password.length < 6) {
      showCustomerAuthMessage(feedback, "Password must contain at least 6 characters.", false);
      return;
    }

    const submitButton = form.querySelector('[type="submit"]');
    submitButton.disabled = true;

    try {
      const formData = new FormData();
      formData.append("action", "signup");
      formData.append("name", name);
      formData.append("phone", phone);
      formData.append("email", email);
      formData.append("password", password);
      formData.append("confirm_password", confirmPassword);

      const response = await fetch("auth-api.php", {
        method: "POST",
        body: formData,
        headers: { "Accept": "application/json" },
        cache: "no-store"
      });
      const result = await response.json();

      if (!response.ok || !result.success) {
        throw new Error(result.message || "Unable to create account.");
      }

      localStorage.setItem(
        CURRENT_CUSTOMER_KEY,
        JSON.stringify(createCustomerSession(result.customer))
      );

      window.location.href = getCustomerPostAuthDestination();

    } catch (error) {
      showCustomerAuthMessage(feedback, error.message, false);

    } finally {
      submitButton.disabled = false;
    }
  });
}

/* ---------- Admin Dashboard ---------- */

function initAdminDashboard() {
  const dashboard = document.getElementById("adminDashboard");

  if (!dashboard || !requireAdminSession()) return;

  dashboard.classList.remove("d-none");

  const orders = getStoredArray(DEMO_ORDERS_KEY);
  const customers = getStoredArray(CUSTOMER_ACCOUNTS_KEY);

  document.getElementById("adminTotalMenuItems").textContent = String(ACTIVE_MENU_CATALOG.length);
  document.getElementById("adminTotalOrders").textContent = String(orders.length);

  document.getElementById("adminPendingOrders").textContent = String(
    orders.filter((order) => order && getOrderStatus(order.status) === "Pending").length
  );

  document.getElementById("adminTotalCustomers").textContent = String(customers.length);

  const recentOrdersBody = document.getElementById("adminRecentOrdersBody");
  const recentOrders = orders.slice(0, 5);

  recentOrdersBody.innerHTML = recentOrders.map((order) => `
    <tr>
      <td class="fw-bold">#${escapeHtml(order.orderId || "")}</td>
      <td>${escapeHtml(order.customerName || "Guest")}</td>
      <td>${escapeHtml(order.foodItems || "")}</td>
      <td>${escapeHtml(order.orderDate || "")}</td>
      <td class="fw-bold">${escapeHtml(order.totalAmount || "")}</td>
      <td>${renderOrderStatusBadge(order.status)}</td>
    </tr>
  `).join("");

  document.getElementById("adminRecentOrdersEmpty")
    .classList.toggle("d-none", recentOrders.length > 0);

  const logoutButton = document.getElementById("adminLogoutButton");

  if (logoutButton) {
    logoutButton.addEventListener("click", logoutAdmin);
  }
}

/* ---------- Manage Menu Page ---------- */

function initManageMenuPage() {
  const menuPage = document.getElementById("manageMenuPage");

  if (!menuPage || !requireAdminSession()) return;

  menuPage.classList.remove("d-none");

  const menuBody = document.getElementById("manageMenuItemsBody");

  menuBody.innerHTML = ACTIVE_MENU_CATALOG.map((item) => `
    <tr>
      <td>${item.id}</td>
      <td class="fw-semibold">${escapeHtml(item.name)}</td>
      <td>${escapeHtml(item.category)}</td>
      <td class="fw-bold">₹${Number(item.price).toFixed(2)}</td>
    </tr>
  `).join("");

  const logoutButton = document.getElementById("adminLogoutButton");

  if (logoutButton) {
    logoutButton.addEventListener("click", logoutAdmin);
  }
}

/* ---------- Manage Orders Page ---------- */

function initManageOrdersPage() {
  const ordersPage = document.getElementById("manageOrdersPage");

  if (!ordersPage || !requireAdminSession()) return;

  ordersPage.classList.remove("d-none");

  const orders = getStoredArray(DEMO_ORDERS_KEY);
  const ordersBody = document.getElementById("manageOrdersBody");

  ordersBody.innerHTML = orders.map((order, index) => {
    const status = getOrderStatus(order.status);

    const statusOptions = ORDER_STATUSES.map((option) => `
      <option value="${option}"${option === status ? " selected" : ""}>
        ${option}
      </option>
    `).join("");

    return `
      <tr>
        <td class="fw-bold">#${escapeHtml(order.orderId || "")}</td>
        <td>${escapeHtml(order.customerName || "Guest")}</td>
        <td>${escapeHtml(order.foodItems || "")}</td>
        <td>${escapeHtml(order.orderDate || "")}</td>
        <td class="fw-bold">${escapeHtml(order.totalAmount || "")}</td>
        <td>
          <select class="form-select form-select-sm admin-order-status"
            data-order-index="${index}"
            aria-label="Status for order ${escapeHtml(order.orderId || String(index + 1))}">
            ${statusOptions}
          </select>
        </td>
      </tr>
    `;
  }).join("");

  document.getElementById("manageOrdersEmpty")
    .classList.toggle("d-none", orders.length > 0);

  ordersBody.querySelectorAll(".admin-order-status").forEach((select) => {
    select.addEventListener("change", () => {
      const index = Number(select.getAttribute("data-order-index"));

      if (
        !Number.isInteger(index) ||
        !orders[index] ||
        !ORDER_STATUSES.includes(select.value)
      ) {
        return;
      }

      orders[index].status = select.value;

      localStorage.setItem(DEMO_ORDERS_KEY, JSON.stringify(orders));

      showToast("Order status updated.");
    });
  });

  const logoutButton = document.getElementById("adminLogoutButton");

  if (logoutButton) {
    logoutButton.addEventListener("click", logoutAdmin);
  }
}

/* ---------- Database Plan SQL Copy Helper ---------- */

function copySqlSchema() {
  const sqlEl = document.getElementById("sqlSchemaCode");

  if (!sqlEl) return;

  if (navigator.clipboard && navigator.clipboard.writeText) {
    navigator.clipboard.writeText(sqlEl.innerText).catch(() => {});
  }

  showToast("Complete SQL schema copied to clipboard!");
}

/* ---------- Fixed Navbar ---------- */

function initFixedNavbar() {
  const navbar = document.querySelector("body > nav.navbar-custom");

  if (!navbar) return;

  const updateContentOffset = () => {
    document.body.style.setProperty(
      "--navbar-fixed-offset",
      `${navbar.getBoundingClientRect().height}px`
    );
  };

  updateContentOffset();

  if ("ResizeObserver" in window) {
    const navbarResizeObserver = new ResizeObserver(updateContentOffset);
    navbarResizeObserver.observe(navbar);
  } else {
    window.addEventListener("resize", updateContentOffset);
    navbar.addEventListener("shown.bs.collapse", updateContentOffset);
    navbar.addEventListener("hidden.bs.collapse", updateContentOffset);
  }
}

/* ---------- Initialize All Modules on DOM Ready ---------- */

document.addEventListener("DOMContentLoaded", async () => {
  initFixedNavbar();

  document.addEventListener("click", (event) => {
    const link = event.target.closest("a[href]");

    if (!link) return;

    if (link.matches("[data-new-order-link]")) {
      event.preventDefault();

      if (getCart().length === 0) {
        window.location.href = "menu.php";
      } else {
        window.location.href = getCurrentCustomer()
          ? "order.php"
          : getCustomerLoginUrl();
      }

      return;
    }

    if (!/^\.?\/?order\.php(?:[?#]|$)/.test(link.getAttribute("href"))) return;

    event.preventDefault();

    if (getCart().length === 0) {
      showToast("Your cart is empty. Add items from the menu first.");
      return;
    }

    if (!getCurrentCustomer()) {
      window.location.href = getCustomerLoginUrl();
    } else {
      window.location.href = "order.php";
    }
  });

  // Load current menu items before initializing cart and menu pages.
  await loadMenuCatalogFromDatabase();

  updateCartBadges();

  initCustomerNavbar();
  initMenuPage();
  initOrderPage();
  initMyOrdersPage();

  initCustomerLoginPage();
  initCustomerSignupPage();

  initAdminDashboard();
  initManageMenuPage();
  initManageOrdersPage();
});
