<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="csrf-token" content="<?= htmlspecialchars($csrf) ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MiniShop - Subscription</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/pages.css">
</head>
<body>
  <header class="navbar">
    <div class="container nav-inner">
      <a href="index.php" class="logo">Mini<span>Shop</span></a>
      <a href="index.php" class="login-link" style="margin-left:auto">Back to Home</a>
    </div>
  </header>
  <main class="wrap">
    <div class="head">
      <h1>My Subscription</h1>
      <p>Manage your preferences and see offers picked for you.</p>
    </div>
    <p id="message" role="status">Loading...</p>
    <?php if (empty($_SESSION['user'])): ?>
      <p><a class="btn btn-primary" href="index.php?r=register">Create an account</a></p>
    <?php endif; ?>
    <div class="split">
      <div id="panel" class="card" hidden>
        <h2>Preferences</h2>
        <p id="email"></p>
        <p id="status"></p>
        <label class="field">Send me offers for
          <select id="preference">
            <option value="All">All products</option>
            <option value="Shirt">Shirts</option>
            <option value="T-Shirt">T-Shirts</option>
          </select>
        </label>
        <button id="saveBtn" class="btn btn-primary wide">Subscribe</button>
        <button id="cancelBtn" class="btn btn-outline wide" hidden>Unsubscribe</button>
      </div>
      <section id="offersBox" hidden>
        <h2>Your Offers</h2>
        <div id="offers" class="product-grid"></div>
      </section>
    </div>
  </main>

  <script src="assets/js/subscription.js"></script>
</body>
</html>
