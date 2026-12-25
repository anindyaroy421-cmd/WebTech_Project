<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="csrf-token" content="<?= htmlspecialchars($csrf) ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MiniShop - Home / Customer</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

  <!-- A. NAVIGATION BAR -->
  <header class="navbar">
    <div class="container nav-inner">
      <a href="#home" class="logo">Mini<span>Shop</span></a>
      <nav id="navLinks" class="nav-links">
        <a href="#home" class="active">Home</a>
        <a href="#products">Customer</a>
        <!-- Placeholders: teammates will replace "#" with their module pages -->
        <a href="#" class="placeholder-link" data-module="Seller">Seller</a>
        <a href="#" class="placeholder-link" data-module="Delivery">Delivery</a>
        <a href="#" class="placeholder-link" data-module="Subscriber">Subscriber</a>
      </nav>
      <input type="search" id="searchInput" class="nav-search" placeholder="Search products...">
      <button id="cartBtn" class="cart-btn" aria-label="Open cart">🛒 <span id="cartCount">0</span></button>
      <a href="#register" id="loginLink" class="login-link">Login / Register</a>
      <button id="menuToggle" class="menu-toggle" aria-label="Toggle menu">☰</button>
    </div>
  </header>

  <main id="home">
    <!-- B. HERO BANNER -->
    <section class="hero">
      <div class="container hero-inner">
        <div class="hero-text">
          <h1>Shop Smarter, Live Better</h1>
          <p>Discover amazing products at the best prices!</p>
          <button id="startShopping" class="btn btn-light">Start Shopping</button>
        </div>
      </div>
    </section>

    <!-- C. CATEGORIES -->
    <section class="container section">
      <h2 class="section-title">Shop by Category</h2>
      <div class="categories" id="categories">
        <button class="cat-btn active" data-cat="All">🏬 All</button>
        <button class="cat-btn" data-cat="Shirt">👔 Shirt</button>
        <button class="cat-btn" data-cat="T-Shirt">👕 T-Shirt</button>
      </div>
    </section>

    <!-- D + F. PRODUCTS, SEARCH, SORT -->
    <section id="products" class="container section">
      <div class="products-head">
        <h2 class="section-title">Popular Products</h2>
        <select id="sortSelect" aria-label="Sort products">
          <option value="default">Sort by: Default</option>
          <option value="low">Price: Low to High</option>
          <option value="high">Price: High to Low</option>
        </select>
      </div>
      <div id="productGrid" class="product-grid"></div>
      <p id="noResults" class="no-results" hidden> No products match your search. Try another word or category.</p>
    </section>

    <!-- I. SPECIAL OFFERS -->
    <section class="container section">
      <div class="offer">
        <div>
          <h2>30% OFF on Selected Shirts &amp; T-Shirts</h2>
          <p>Limited time deals on your favourite products.</p>
        </div>
        <button id="shopNow" class="btn btn-light">Shop Now</button>
      </div>
    </section>

    <!-- H. WHY CHOOSE MINISHOP -->
    <section class="container section">
      <h2 class="section-title">Why Choose MiniShop?</h2>
      <div class="features">
        <div class="feature"><span>🚚</span><h3>Fast Delivery</h3><p>Quick shipping to your door.</p></div>
        <div class="feature"><span>🔒</span><h3>Secure Payment</h3><p>Your payments stay protected.</p></div>
        <div class="feature"><span>💬</span><h3>24/7 Customer Support</h3><p>We are always here to help.</p></div>
        <div class="feature"><span>↩️</span><h3>Easy Returns</h3><p>Hassle-free return policy.</p></div>
      </div>
    </section>

    <!-- G. CUSTOMER REGISTRATION -->
    <section id="register" class="container section">
      <h2 class="section-title">Customer Registration</h2>
      <!-- Later: set action="register.php" method="post" and remove the JS preventDefault -->
      <form id="registerForm" class="form-card" novalidate>
        <label for="fullName">Full Name</label>
        <input type="text" id="fullName" name="full_name" placeholder="Your full name">
        <small class="error" id="fullNameError"></small>

        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" placeholder="you@example.com">
        <small class="error" id="emailError"></small>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="At least 6 characters">
        <small class="error" id="passwordError"></small>

        <label for="confirmPassword">Confirm Password</label>
        <input type="password" id="confirmPassword" name="confirm_password" placeholder="Repeat password">
        <small class="error" id="confirmPasswordError"></small>

        <label for="phone">Phone Number</label>
        <input type="tel" id="phone" name="phone" placeholder="e.g. 01712345678">
        <small class="error" id="phoneError"></small>

        <label for="address">Address</label>
        <textarea id="address" name="address" rows="3" placeholder="Your address"></textarea>
        <small class="error" id="addressError"></small>

        <button type="submit" class="btn btn-primary">Register</button>
        <p id="registerSuccess" class="success" hidden></p>
      </form>
    </section>

    <!-- J. NEWSLETTER -->
    <section id="newsletter" class="container section">
      <div class="newsletter">
        <h2>Subscribe to our Newsletter</h2>
        <p>Get the latest deals straight to your inbox.</p>
        <!-- Later: connect to the Subscriber module with PHP -->
        <form id="newsletterForm" class="news-form" novalidate>
          <input type="email" id="newsEmail" placeholder="Enter your email">
          <button type="submit" class="btn btn-light">Subscribe</button>
        </form>
        <p id="newsMessage" class="news-message"></p>
      </div>
    </section>
  </main>

  <!-- K. FOOTER -->
  <footer class="footer">
    <div class="container footer-inner">
      <div>
        <a href="#home" class="logo">Mini<span>Shop</span></a>
        <p>Shop smarter, live better.</p>
      </div>
      <div class="footer-links">
        <a href="#" class="info-link" data-info="About Us">About Us</a>
        <a href="#" class="info-link" data-info="Contact Us">Contact Us</a>
        <a href="#" class="info-link" data-info="Privacy Policy">Privacy Policy</a>
        <a href="#" class="info-link" data-info="Terms and Conditions">Terms and Conditions</a>
      </div>
      <div class="socials">
        <a href="#" class="info-link" data-info="Facebook" aria-label="Facebook">f</a>
        <a href="#" class="info-link" data-info="Twitter / X" aria-label="Twitter">t</a>
        <a href="#" class="info-link" data-info="Instagram" aria-label="Instagram">i</a>
        <a href="#" class="info-link" data-info="LinkedIn" aria-label="LinkedIn">in</a>
      </div>
    </div>
    <p class="copyright">&copy; 2026 MiniShop. All rights reserved. (University demo project)</p>
  </footer>

  <!-- E. CART DRAWER -->
  <div id="overlay" class="overlay" hidden></div>
  <aside id="cartDrawer" class="cart-drawer" aria-label="Shopping cart">
    <div class="drawer-head"><h2>Your Cart</h2><button id="closeCart" class="icon-btn" aria-label="Close cart">✕</button></div>
    <div id="cartItems" class="cart-items"></div>
    <div class="cart-summary">
      <p>Subtotal: <strong id="cartSubtotal">$0.00</strong></p>
      <p>Shipping: <strong>Free</strong></p>
      <p class="total">Total: <strong id="cartTotal">$0.00</strong></p>
      <button id="checkoutBtn" class="btn btn-primary">Buy</button>
      <button id="clearCartBtn" class="btn btn-outline">Clear Cart</button>
    </div>
  </aside>

  <!-- PRODUCT DETAILS MODAL -->
  <div id="detailsModal" class="modal" hidden>
    <div class="modal-box">
      <button id="closeModal" class="icon-btn" aria-label="Close details">✕</button>
      <div id="modalContent"></div>
    </div>
  </div>

  <!-- LOGIN MODAL -->
  <div id="loginModal" class="modal" hidden>
    <div class="modal-box form-card">
      <button type="button" id="closeLogin" class="icon-btn" aria-label="Close login">✕</button>
      <h2>Customer Login</h2>
      <form id="loginForm" novalidate>
        <label for="loginEmail">Email Address</label>
        <input type="email" id="loginEmail" autocomplete="username">
        <label for="loginPassword">Password</label>
        <input type="password" id="loginPassword" autocomplete="current-password">
        <small class="error" id="loginError"></small>
        <button type="submit" class="btn btn-primary">Login</button>
        <button type="button" id="goRegister" class="btn btn-outline">New here? Register</button>
      </form>
    </div>
  </div>

  <!-- Small popup message -->
  <div id="toast" class="toast"></div>

  <script src="assets/js/script.js"></script>
</body>
</html>
