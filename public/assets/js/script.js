/* ===== 1. API (Fetch + JSON) ===== */
let csrfToken = document.querySelector('meta[name="csrf-token"]').content;

/* GET when body is omitted, otherwise POST. Always resolves to {success, message, data}. */
async function api(route, body, params) {
  const url = "index.php?" + new URLSearchParams(Object.assign({ r: route }, params));
  const options = body === undefined ? {} : {
    method: "POST",
    headers: { "Content-Type": "application/json", "X-CSRF-Token": csrfToken },
    body: JSON.stringify(body)
  };
  try {
    const response = await fetch(url, options);
    const json = await response.json();
    json.status = response.status;
    if (json.data && json.data.csrf) csrfToken = json.data.csrf;
    return json;
  } catch (e) {
    return { success: false, message: "Cannot reach the server. Please try again." };
  }
}

/* ===== 2. PAGE ELEMENTS ===== */
const productGrid = document.getElementById("productGrid");
const noResults = document.getElementById("noResults");
const searchInput = document.getElementById("searchInput");
const sortSelect = document.getElementById("sortSelect");
const cartDrawer = document.getElementById("cartDrawer");
const overlay = document.getElementById("overlay");
const cartItemsBox = document.getElementById("cartItems");
const detailsModal = document.getElementById("detailsModal");
const loginModal = document.getElementById("loginModal");

let currentCategory = "All";
let products = [];
let cart = { items: [], count: 0, subtotal: 0, total: 0 };
let user = null;

/* ===== 3. HELPERS ===== */
function money(n) { return "$" + Number(n).toFixed(2); }
/* Escape database text before putting it into HTML (seller-added products) */
function esc(text) {
  return String(text ?? "").replace(/[&<>"']/g, function (c) {
    return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c];
  });
}
function pictureTag(p) {
  if (!p.image) return "";
  return '<img src="' + esc(p.image) + '" alt="' + esc(p.name) + '" onerror="this.remove()">';
}
function findProduct(id) { return products.find(function (p) { return p.id === id; }); }

function showToast(message) {
  const toast = document.getElementById("toast");
  toast.textContent = message;
  toast.classList.add("show");
  setTimeout(function () { toast.classList.remove("show"); }, 2200);
}

function scrollToId(id) { document.getElementById(id).scrollIntoView({ behavior: "smooth" }); }

/* ===== 4. PRODUCTS (search, filter, sort on the server) ===== */
let requestNo = 0, searchTimer;
async function loadProducts() {
  const mine = ++requestNo;
  const res = await api("api/products", undefined,
    { search: searchInput.value.trim(), category: currentCategory, sort: sortSelect.value });
  if (mine !== requestNo) return; // an older, slower answer
  if (!res.success) { showToast(res.message); return; }
  products = res.data.products;
  renderProducts();
}

function renderProducts() {
  productGrid.innerHTML = products.map(function (p) {
    const badge = p.discount > 0 ? '<span class="badge">-' + p.discount + '%</span>' : "";
    const oldPrice = p.discount > 0 ? "<s>" + money(p.price / (1 - p.discount / 100)) + "</s>" : "";
    return '<article class="product-card">' + badge +
      '<div class="product-img">' + esc(p.icon) + pictureTag(p) + '</div>' +
      '<h3>' + esc(p.name) + '</h3><span class="product-cat">' + esc(p.category) + '</span>' +
      '<div class="price">' + money(p.price) + oldPrice + '</div>' +
      '<div class="card-actions">' +
      '<button class="btn btn-details" data-action="details" data-id="' + p.id + '">View Details</button>' +
      '<button class="btn btn-add" data-action="add" data-id="' + p.id + '">Add to Cart</button>' +
      '</div></article>';
  }).join("");
  noResults.hidden = products.length > 0;
}

productGrid.addEventListener("click", function (e) {
  const btn = e.target.closest("button");
  if (!btn) return;
  const id = Number(btn.dataset.id);
  if (btn.dataset.action === "add") addToCart(id);
  if (btn.dataset.action === "details") openDetails(id);
});

searchInput.addEventListener("input", function () {
  clearTimeout(searchTimer);
  searchTimer = setTimeout(loadProducts, 300);
  if (searchInput.value.trim() !== "") scrollToId("products");
});
sortSelect.addEventListener("change", loadProducts);

/* Category buttons */
document.getElementById("categories").addEventListener("click", function (e) {
  const btn = e.target.closest(".cat-btn");
  if (!btn) return;
  currentCategory = btn.dataset.cat;
  document.querySelectorAll(".cat-btn").forEach(function (b) { b.classList.remove("active"); });
  btn.classList.add("active");
  loadProducts();
  scrollToId("products");
});

/* ===== 5. SHOPPING CART (stored in MySQL) ===== */
async function cartRequest(route, body) {
  const res = await api(route, body);
  if (res.success) { cart = res.data; renderCart(); }
  if (!res.success || route === "api/cart/add") showToast(res.message);
}
function addToCart(id) { cartRequest("api/cart/add", { id: id }); }
function changeQty(id, change) { cartRequest("api/cart/update", { id: id, change: change }); }
function removeFromCart(id) { cartRequest("api/cart/remove", { id: id }); }

function renderCart() {
  cartItemsBox.innerHTML = cart.items.length === 0
    ? '<div class="empty-cart">🛒<br>Your cart is empty.<br>Add some products!</div>'
    : cart.items.map(function (p) {
      return '<div class="cart-item"><div class="ci-icon">' + esc(p.icon) + '</div>' +
        '<div class="ci-info"><strong>' + esc(p.name) + '</strong><p>' + money(p.price) + ' each</p>' +
        '<div class="qty"><button data-act="minus" data-id="' + p.id + '">-</button><span>' + p.qty +
        '</span><button data-act="plus" data-id="' + p.id + '">+</button></div></div>' +
        '<div><strong>' + money(p.lineTotal) + '</strong><br>' +
        '<button class="remove-btn" data-act="remove" data-id="' + p.id + '" aria-label="Remove">🗑</button></div></div>';
    }).join("");
  document.getElementById("cartSubtotal").textContent = money(cart.subtotal);
  document.getElementById("cartTotal").textContent = money(cart.total);
  document.getElementById("cartCount").textContent = cart.count;
}

cartItemsBox.addEventListener("click", function (e) {
  const btn = e.target.closest("button");
  if (!btn) return;
  const id = Number(btn.dataset.id);
  if (btn.dataset.act === "plus") changeQty(id, 1);
  if (btn.dataset.act === "minus") changeQty(id, -1);
  if (btn.dataset.act === "remove") removeFromCart(id);
});

function openCart() { cartDrawer.classList.add("open"); overlay.hidden = false; }
function closeCart() { cartDrawer.classList.remove("open"); overlay.hidden = true; }
document.getElementById("cartBtn").addEventListener("click", openCart);
document.getElementById("closeCart").addEventListener("click", closeCart);
overlay.addEventListener("click", closeCart);

document.getElementById("clearCartBtn").addEventListener("click", function () {
  if (cart.count === 0) { showToast("Cart is already empty"); return; }
  cartRequest("api/cart/clear", {});
});

/* Login / logout (PHP session) */
const loginLink = document.getElementById("loginLink");
const loginForm = document.getElementById("loginForm");
function updateLoginLink() {
  loginLink.textContent = user ? "Hi, " + user.name + " (Logout)" : "Login / Register";
}
function openLogin() { document.getElementById("loginError").textContent = ""; loginModal.hidden = false; }
function closeLogin() { loginModal.hidden = true; loginForm.reset(); }

loginLink.addEventListener("click", async function (e) {
  e.preventDefault();
  if (!user) { openLogin(); return; }
  const res = await api("api/logout", {});
  if (res.success) {
    user = null;
    updateLoginLink();
    cartRequest("api/cart");
  }
  showToast(res.message);
});
loginForm.addEventListener("submit", async function (e) {
  e.preventDefault();
  const res = await api("api/login", {
    email: document.getElementById("loginEmail").value.trim(),
    password: document.getElementById("loginPassword").value
  });
  if (!res.success) { document.getElementById("loginError").textContent = res.message; return; }
  user = res.data.user;
  updateLoginLink();
  closeLogin();
  showToast(res.message);
  cartRequest("api/cart");
});
document.getElementById("closeLogin").addEventListener("click", closeLogin);
document.getElementById("goRegister").addEventListener("click", function () { closeLogin(); scrollToId("register"); });
loginModal.addEventListener("click", function (e) { if (e.target === loginModal) closeLogin(); });

/* BUY button */
const checkoutBtn = document.getElementById("checkoutBtn");
checkoutBtn.addEventListener("click", async function () {
  if (cart.count === 0) { showToast("Your cart is empty"); return; }
  if (!user) { closeCart(); openLogin(); showToast("Please login / register first to buy"); return; }
  checkoutBtn.disabled = true;
  const res = await api("api/checkout", {});
  checkoutBtn.disabled = false;
  showToast(res.message);
  if (res.success) closeCart();
  if (res.status === 401) { user = null; updateLoginLink(); closeCart(); openLogin(); }
  cartRequest("api/cart");
});

/* ===== 6. PRODUCT DETAILS MODAL ===== */
function openDetails(id) {
  const p = findProduct(id);
  document.getElementById("modalContent").innerHTML =
    '<div class="product-img">' + esc(p.icon) + pictureTag(p) + '</div><h2>' + esc(p.name) + '</h2>' +
    '<p class="product-cat">' + esc(p.category) + '</p><p>' + esc(p.desc) + '</p>' +
    '<div class="price">' + money(p.price) + '</div>' +
    '<button class="btn btn-primary" id="modalAdd">Add to Cart</button>';
  document.getElementById("modalAdd").addEventListener("click", function () { addToCart(id); closeDetails(); });
  detailsModal.hidden = false;
}
function closeDetails() { detailsModal.hidden = true; }
document.getElementById("closeModal").addEventListener("click", closeDetails);
detailsModal.addEventListener("click", function (e) { if (e.target === detailsModal) closeDetails(); });
document.addEventListener("keydown", function (e) { if (e.key === "Escape") { closeDetails(); closeCart(); closeLogin(); } });

/* ===== 7. REGISTRATION FORM VALIDATION ===== */
const registerForm = document.getElementById("registerForm");
function setError(field, message) {
  document.getElementById(field + "Error").textContent = message;
  document.getElementById(field).classList.toggle("invalid", message !== "");
  return message === "";
}
function validEmail(text) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(text); }

registerForm.addEventListener("submit", async function (e) {
  e.preventDefault();
  const name = document.getElementById("fullName").value.trim();
  const email = document.getElementById("email").value.trim();
  const pass = document.getElementById("password").value;
  const confirm = document.getElementById("confirmPassword").value;
  const phone = document.getElementById("phone").value.trim();
  const address = document.getElementById("address").value.trim();
  const success = document.getElementById("registerSuccess");
  success.hidden = true;

  let ok = true;
  ok = setError("fullName", name === "" ? "Full name is required." : "") && ok;
  ok = setError("email", email === "" ? "Email is required." : (!validEmail(email) ? "Enter a valid email address." : "")) && ok;
  ok = setError("password", pass === "" ? "Password is required." : (pass.length < 6 ? "Password must be at least 6 characters." : "")) && ok;
  ok = setError("confirmPassword", confirm === "" ? "Please confirm your password." : (confirm !== pass ? "Passwords do not match." : "")) && ok;
  ok = setError("phone", phone === "" ? "Phone number is required." : (!/^[0-9+\-\s]{7,15}$/.test(phone) ? "Enter a valid phone number." : "")) && ok;
  ok = setError("address", address === "" ? "Address is required." : "") && ok;

  if (!ok) return;
  const res = await api("api/register", { full_name: name, email: email, password: pass,
    confirm_password: confirm, phone: phone, address: address });
  if (!res.success) {
    Object.entries(res.errors || {}).forEach(function (entry) { setError(entry[0], entry[1]); });
    showToast(res.message);
    return;
  }
  user = res.data.user;
  updateLoginLink();
  success.textContent = "✅ " + res.message + " You are now logged in and can buy products.";
  success.hidden = false;
  registerForm.reset();
  cartRequest("api/cart");
});

/* ===== 8. NEWSLETTER ===== */
document.getElementById("newsletterForm").addEventListener("submit", async function (e) {
  e.preventDefault();
  const input = document.getElementById("newsEmail");
  const msg = document.getElementById("newsMessage");
  const res = validEmail(input.value.trim())
    ? await api("api/newsletter", { email: input.value.trim() })
    : { success: false, message: "Please enter a valid email address." };
  msg.textContent = (res.success ? "✅ " : "❌ ") + res.message;
  msg.style.color = res.success ? "#86EFAC" : "#FCA5A5";
  if (res.success) input.value = "";
});

/* ===== 9. NAVIGATION, BUTTONS, LINKS ===== */
document.getElementById("startShopping").addEventListener("click", function () { scrollToId("products"); });
document.getElementById("shopNow").addEventListener("click", function () { scrollToId("products"); });

/* Mobile menu */
const navLinks = document.getElementById("navLinks");
document.getElementById("menuToggle").addEventListener("click", function () { navLinks.classList.toggle("open"); });
navLinks.addEventListener("click", function () { navLinks.classList.remove("open"); });

/* Teammate modules: replace href="#" in index.html with the real page, e.g. seller/index.html */
document.querySelectorAll(".placeholder-link").forEach(function (link) {
  link.addEventListener("click", function (e) {
    if (link.getAttribute("href") === "#") {
      e.preventDefault();
      showToast(link.dataset.module + " module will be linked here");
    }
  });
});
/* Footer / social placeholders */
document.querySelectorAll(".info-link").forEach(function (link) {
  link.addEventListener("click", function (e) {
    e.preventDefault();
    showToast(link.dataset.info + " page is not part of this demo");
  });
});

/* ===== 10. START ===== */
renderCart();
loadProducts();
cartRequest("api/cart");
api("api/me").then(function (res) {
  if (res.success) { user = res.data.user; updateLoginLink(); }
});
