
/* ==========================================================================
   Online Food Order System - Frontend UI Interactions
   Developer: Priyadarshini S A
   Note: Static frontend helper script using localStorage for demo UX.
   ========================================================================== */

const MENU_CATALOG = [
  { id: 1, name: "Hyderabadi Chicken Dum Biryani", category: "Biryani", price: 299, rating: "4.9", time: "30 mins", veg: false, image: "https://images.unsplash.com/photo-1589302168068-964664d93dc0?auto=format&fit=crop&w=800&q=80", description: "Fragrant basmati rice slow-cooked on dum with saffron, caramelized onions, and spiced chicken." },
  { id: 2, name: "Royal Veg Zafrani Biryani", category: "Biryani", price: 249, rating: "4.7", time: "25 mins", veg: true, image: "https://images.unsplash.com/photo-1606491956689-2ea866880c84?auto=format&fit=crop&w=800&q=80", description: "Aromatic long-grain basmati layered with garden vegetables, cashews, mint, and raita." },
  { id: 3, name: "Classic Margherita Pizza", category: "Pizza", price: 279, rating: "4.8", time: "25 mins", veg: true, image: "https://images.unsplash.com/photo-1574071318508-1cdbab80d002?auto=format&fit=crop&w=800&q=80", description: "Hand-stretched sourdough crust topped with San Marzano tomato sauce, mozzarella, and fresh basil." },
  { id: 4, name: "Wood-Fired Pepperoni Feast", category: "Pizza", price: 369, rating: "4.8", time: "28 mins", veg: false, image: "https://images.unsplash.com/photo-1594007654729-407eedc4be65?auto=format&fit=crop&w=800&q=80", description: "Crisp golden crust layered with smoky chicken pepperoni, extra mozzarella, and oregano." },
  { id: 5, name: "Garden Veggie Supreme Pizza", category: "Pizza", price: 319, rating: "4.6", time: "25 mins", veg: true, image: "https://images.unsplash.com/photo-1542834291-c514e77b215f?auto=format&fit=crop&w=800&q=80", description: "Loaded with roasted bell peppers, olives, sweet corn, mushrooms, and melted cheddar." },
  { id: 6, name: "Signature Smash Cheeseburger", category: "Burger", price: 199, rating: "4.7", time: "20 mins", veg: false, image: "https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=800&q=80", description: "Juicy grilled patty, double cheddar melt, crisp iceberg lettuce, and smoky house sauce." },
  { id: 7, name: "Double Decker Crispy Burger", category: "Burger", price: 239, rating: "4.8", time: "22 mins", veg: false, image: "https://images.unsplash.com/photo-1607013251379-e6eecfffe234?auto=format&fit=crop&w=800&q=80", description: "Two seasoned patties stacked with caramelized onions, jalapenos, and toasted brioche bun." },
  { id: 8, name: "Herbed Paneer Crunch Burger", category: "Burger", price: 179, rating: "4.6", time: "18 mins", veg: true, image: "https://images.unsplash.com/photo-1550547660-d9450f859349?auto=format&fit=crop&w=800&q=80", description: "Crispy golden paneer fillet paired with mint mayo, tomatoes, and pickled gherkins." },
  { id: 9, name: "Grand Maharaja Indian Thali", category: "Indian Meals", price: 329, rating: "4.9", time: "30 mins", veg: true, image: "https://images.unsplash.com/photo-1567188040759-fb8a883dc6d8?auto=format&fit=crop&w=800&q=80", description: "Complete Indian meal with paneer curry, dal makhani, jeera rice, 2 butter naans, salad & sweet." },
  { id: 10, name: "Paneer Butter Masala & Naan", category: "Indian Meals", price: 269, rating: "4.8", time: "25 mins", veg: true, image: "https://images.unsplash.com/photo-1631452180519-c014fe946bc7?auto=format&fit=crop&w=800&q=80", description: "Velvety tomato-cashew gravy simmered with soft cottage cheese cubes and two garlic naans." },
  { id: 11, name: "Old Delhi Butter Chicken Bowl", category: "Indian Meals", price: 299, rating: "4.9", time: "28 mins", veg: false, image: "https://images.unsplash.com/photo-1603894584373-5ac82b2ae398?auto=format&fit=crop&w=800&q=80", description: "Tandoor-charred chicken simmered in rich makhani gravy, served with fragrant jeera rice." },
  { id: 12, name: "Belgian Chocolate Fudge Cake", category: "Desserts", price: 169, rating: "4.9", time: "15 mins", veg: true, image: "https://images.unsplash.com/photo-1612078960206-1709f1f0c969?auto=format&fit=crop&w=800&q=80", description: "Decadent dark chocolate sponge layered with silky ganache and warm chocolate drizzle." },
  { id: 13, name: "Artisan Gelato Trio Sundae", category: "Desserts", price: 149, rating: "4.7", time: "15 mins", veg: true, image: "https://images.unsplash.com/photo-1563805042-7684c019e1cb?auto=format&fit=crop&w=800&q=80", description: "Three scoops of velvety vanilla, chocolate, and berry ice cream topped with roasted nuts." },
  { id: 14, name: "Caramel Cold Brew Coffee", category: "Beverages", price: 139, rating: "4.8", time: "12 mins", veg: true, image: "https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=800&q=80", description: "Slow-steeped 18-hour cold brew poured over ice with creamy milk and caramel swirl." },
  { id: 15, name: "Roasted Hazelnut Cappuccino", category: "Beverages", price: 129, rating: "4.7", time: "12 mins", veg: true, image: "https://images.unsplash.com/photo-1541167760496-1628856ab772?auto=format&fit=crop&w=800&q=80", description: "Freshly pulled espresso balanced with velvety steamed microfoam and roasted hazelnut." }
];

const CUSTOMER_ACCOUNTS_KEY = "spiceCrustCustomers";
const CURRENT_CUSTOMER_KEY = "spiceCrustCurrentCustomer";
const DEMO_ORDERS_KEY = "spiceCrustDemoOrders";
const ADMIN_SESSION_KEY = "spiceCrustAdminSession";

const ORDER_STATUSES = ["Pending", "Preparing", "Delivered", "Cancelled"];

const ORDER_STATUS_STYLES = {
  Pending: { className: "status-pending", icon: "bi-hourglass-split" },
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

function logoutCustomer() {
  localStorage.removeItem(CURRENT_CUSTOMER_KEY);
  window.location.href = "index.php";
}

function logoutAdmin() {
  localStorage.removeItem(ADMIN_SESSION_KEY);
  window.location.href = "admin-login.php";
}

function getCustomerPostAuthDestination() {
  const returnTo = new URLSearchParams(window.location.search).get("returnTo");

  return returnTo === "order.php" ? "order.php" : "my-orders.php";
}

function getCustomerLoginUrl() {
  return "login.php?returnTo=order.php&reason=authRequired";
}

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
    const storedCart = JSON.parse(localStorage.getItem("spiceCrustCart") || "[]");

    if (!Array.isArray(storedCart)) return [];

    return storedCart.reduce((cart, storedItem) => {
      const menuItem = MENU_CATALOG.find(
        (item) => item.id === Number(storedItem.id)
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
  localStorage.setItem("spiceCrustCart", JSON.stringify(cart));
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
  const item = MENU_CATALOG.find((menuItem) => menuItem.id === Number(itemId));

  if (!item) return;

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

  localStorage.setItem("selectedOrderItemId", String(item.id));
  saveCart(cart);

  showToast(`${escapeHtml(item.name)} added to cart successfully!`);
}

/* ---------- Copy Coupon Code Helper ---------- */

function copyCoupon(code) {
  if (navigator.clipboard && navigator.clipboard.writeText) {
    navigator.clipboard.writeText(code).catch(() => {});
  }

  showToast(`Coupon code <strong>${code}</strong> copied! Apply on checkout.`);
}

/* ---------- Menu Page Rendering and Filtering ---------- */

function initMenuPage() {
  const menuGrid = document.getElementById("menuGrid");

  if (!menuGrid) return;

  const searchInput = document.getElementById("menuSearchInput");
  const filterBtns = document.querySelectorAll(".category-filter-btn");
  const emptyState = document.getElementById("menuEmptyState");
  const resultCounter = document.getElementById("menuResultCount");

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

  function renderMenu() {
    const query = (searchInput ? searchInput.value : "").trim().toLowerCase();

    const filtered = MENU_CATALOG.filter((item) => {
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
            <img src="${item.image}" alt="${item.name}" loading="lazy"
              onerror="this.src='images/food-fallback.svg'">

            <span class="food-badge-top">${item.category}</span>

            <span class="food-rating-badge">
              <i class="bi bi-star-fill text-warning me-1"></i>${item.rating}
            </span>
          </div>

          <div class="food-card-body">
            <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
              <h5 class="fw-bold mb-0 fs-5">${item.name}</h5>

              <span class="diet-dot ${item.veg ? "" : "non-veg"} mt-1"
                title="${item.veg ? "Vegetarian" : "Non-Vegetarian"}"></span>
            </div>

            <p class="text-muted small mb-3 flex-grow-1">${item.description}</p>

            <div class="d-flex align-items-center justify-content-between pt-2 border-top border-light-subtle">
              <div>
                <span class="food-price">₹${item.price}</span>
                <small class="d-block text-muted">
                  <i class="bi bi-clock me-1"></i>${item.time}
                </small>
              </div>

              <div class="d-flex gap-2">
                <button type="button" class="btn btn-brand btn-sm px-3"
                  onclick="addItemToCart(${item.id})">
                  <i class="bi bi-cart-plus me-1"></i>Add to Cart
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    `).join("");
  }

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

  syncActiveButton();
  renderMenu();
}

/* ---------- Order Page Calculation and Submission ---------- */

function initOrderPage() {
  const orderForm = document.getElementById("foodOrderForm");

  if (!orderForm) return;
  if (orderForm.dataset.orderComplete === "true") return;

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

  // Populate the cart summary.
  function renderCart(cart) {
    const itemSubtotal = cart.reduce((sum, item) => sum + item.price * item.qty, 0);
    const hasItems = cart.length > 0;
    const deliveryFee = hasItems ? deliveryFeeAmount : 0;
    const gstAmount = hasItems ? Math.round(itemSubtotal * gstRatePercent) / 100 : 0;
    const platformFee = hasItems ? platformFeeAmount : 0;
    const total = itemSubtotal + deliveryFee + gstAmount + platformFee;

    cartItemsBody.innerHTML = cart.map((cartItem) => {
      const item = MENU_CATALOG.find((menuItem) => menuItem.id === cartItem.id);
      if (!item) return "";

      return `
        <tr>
          <td class="fw-semibold">${escapeHtml(item.name)}</td>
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

    const itemId = Number(button.dataset.itemId);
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

  // Validate, save demo order, and submit the form to PHP.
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
}

/* ---------- My Orders Page ---------- */

function initMyOrdersPage() {
  const tableBody = document.getElementById("ordersTableBody");

  if (!tableBody) return;

  const customer = getCurrentCustomer();

  if (!customer) {
    window.location.replace("login.php");
    return;
  }

  document.getElementById("customerProfileName").textContent = customer.name;
  document.getElementById("customerProfilePhone").textContent = customer.phone;

  const statusFilterBtns = document.querySelectorAll(".order-status-filter");

  const statusCounts = {
    Pending: document.getElementById("pendingOrderCount"),
    Preparing: document.getElementById("preparingOrderCount"),
    Delivered: document.getElementById("deliveredOrderCount"),
    Cancelled: document.getElementById("cancelledOrderCount")
  };

  let currentStatusFilter = "All";

  const customerOrders = getStoredArray(DEMO_ORDERS_KEY)
    .filter((order) => order && order.accountId === customer.accountId)
    .map((order) => ({
      ...order,
      status: getOrderStatus(order.status)
    }));

  tableBody.innerHTML = customerOrders.map((order) => `
    <tr data-status="${order.status}">
      <td class="fw-bold text-primary">#${escapeHtml(order.orderId || "")}</td>

      <td>
        <div class="fw-semibold">
          ${escapeHtml(order.customerName || customer.name)}
        </div>
        <small class="text-muted">
          ${escapeHtml(order.customerPhone || customer.phone)}
        </small>
      </td>

      <td>${escapeHtml(order.foodItems || "")}</td>
      <td>${escapeHtml(order.orderDate || "")}</td>
      <td class="fw-bold">${escapeHtml(order.totalAmount || "")}</td>
      <td>${renderOrderStatusBadge(order.status)}</td>
    </tr>
  `).join("");

  ORDER_STATUSES.forEach((status) => {
    if (statusCounts[status]) {
      statusCounts[status].textContent = String(
        customerOrders.filter((order) => order.status === status).length
      );
    }
  });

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

    const emptyMsg = document.getElementById("ordersEmptyMsg");
    const emptyText = document.getElementById("ordersEmptyText");

    if (emptyMsg) {
      emptyMsg.classList.toggle("d-none", visibleCount > 0);
    }

    if (emptyText && visibleCount === 0) {
      emptyText.textContent = customerOrders.length === 0
        ? "You haven't placed any orders yet."
        : "No orders match the selected status filter.";
    }
  }

  statusFilterBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
      currentStatusFilter = btn.getAttribute("data-status");

      statusFilterBtns.forEach((button) => button.classList.remove("active"));

      btn.classList.add("active");
      applyStatusFilter();
    });
  });

  applyStatusFilter();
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

  form.addEventListener("submit", (event) => {
    event.preventDefault();

    if (!form.checkValidity()) {
      form.classList.add("was-validated");
      return;
    }

    const email = document.getElementById("customerLoginEmail").value.trim().toLowerCase();
    const password = document.getElementById("customerLoginPassword").value;

    const customer = getStoredArray(CUSTOMER_ACCOUNTS_KEY).find(
      (account) => account.email === email && account.password === password
    );

    if (!customer) {
      showCustomerAuthMessage(
        feedback,
        "Email or password is incorrect.",
        false
      );
      return;
    }

    localStorage.setItem(
      CURRENT_CUSTOMER_KEY,
      JSON.stringify(createCustomerSession(customer))
    );

    window.location.href = getCustomerPostAuthDestination();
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

  form.addEventListener("submit", (event) => {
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

    const customers = getStoredArray(CUSTOMER_ACCOUNTS_KEY);

    if (customers.some((customer) => customer.email === email)) {
      showCustomerAuthMessage(
        feedback,
        "An account with this email already exists. Please log in.",
        false
      );
      return;
    }

    const accountId =
      `cust_${Date.now().toString(36)}_${Math.random().toString(36).slice(2, 10)}`;

    const customer = {
      accountId,
      name,
      phone,
      email,
      password
    };

    customers.push(customer);

    localStorage.setItem(CUSTOMER_ACCOUNTS_KEY, JSON.stringify(customers));

    localStorage.setItem(
      CURRENT_CUSTOMER_KEY,
      JSON.stringify(createCustomerSession(customer))
    );

    window.location.href = getCustomerPostAuthDestination();
  });
}

/* ---------- Admin Dashboard ---------- */

function initAdminDashboard() {
  const dashboard = document.getElementById("adminDashboard");

  if (!dashboard || !requireAdminSession()) return;

  dashboard.classList.remove("d-none");

  const orders = getStoredArray(DEMO_ORDERS_KEY);
  const customers = getStoredArray(CUSTOMER_ACCOUNTS_KEY);

  document.getElementById("adminTotalMenuItems").textContent = String(MENU_CATALOG.length);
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

  menuBody.innerHTML = MENU_CATALOG.map((item) => `
    <tr>
      <td>${item.id}</td>
      <td class="fw-semibold">${escapeHtml(item.name)}</td>
      <td>${escapeHtml(item.category)}</td>
      <td class="fw-bold">₹${item.price.toFixed(2)}</td>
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

/* ---------- Initialize All Modules on DOM Ready ---------- */

document.addEventListener("DOMContentLoaded", () => {

  // Redirect customers to the correct PHP login page when necessary.
  document.addEventListener("click", (event) => {
    const link = event.target.closest("a[href]");

    if (!link || !/^\.?\/?order\.php(?:[?#]|$)/.test(link.getAttribute("href"))) return;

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
