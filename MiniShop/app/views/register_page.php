<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf']) ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MiniShop - Register</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/pages.css">
</head>
<body>
  <header class="navbar"><div class="container nav-inner">
    <a href="index.php" class="logo">Mini<span>Shop</span></a>
    <a href="index.php" class="login-link" style="margin-left:auto">Home</a>
  </div></header>
  <main class="wrap">
    <div class="card auth">
      <aside>
        <h1>Join MiniShop</h1>
        <p>Create an account to get offers on shirts and t-shirts, and manage your subscription.</p>
      </aside>
      <form id="regForm" novalidate>
        <h2>Create your account</h2>
        <p id="message" role="status"></p>
        <label class="field">Full name<input name="full_name" type="text"></label>
        <label class="field">Email<input name="email" type="email"></label>
        <label class="field">Password (minimum 6 characters)<input name="password" type="password"></label>
        <label class="field">Confirm password<input name="confirm_password" type="password"></label>
        <label class="field">Phone<input name="phone" type="tel"></label>
        <label class="field">Address<input name="address" type="text"></label>
        <button class="btn btn-primary wide">Register</button>
      </form>
    </div>
  </main>
  <script>
    document.getElementById("regForm").addEventListener("submit", async function (e) {
      e.preventDefault();
      const res = await (await fetch("index.php?r=api/register", {
        method: "POST",
        headers: { "Content-Type": "application/json", "X-CSRF-Token": document.querySelector('meta[name="csrf-token"]').content },
        body: JSON.stringify(Object.fromEntries(new FormData(this)))
      })).json();
      if (res.success) { location.href = "index.php?r=subscription"; return; }
      document.getElementById("message").textContent = Object.values(res.errors || {}).join(" ") || res.message;
    });
  </script>
</body>
</html>
