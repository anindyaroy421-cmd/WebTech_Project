<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="csrf-token" content="<?= htmlspecialchars($csrf) ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MiniShop - Admin</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/pages.css">
</head>
<body>
  <header class="navbar"><div class="container nav-inner">
    <a href="index.php" class="logo">Mini<span>Shop</span></a>
    <a href="index.php?r=subscription" class="login-link" style="margin-left:auto">Subscribe page</a>
  </div></header>
  <main class="wrap">
    <div class="head"><h1>Admin Panel</h1><p>Manage discounts and view subscribers.</p></div>
    <p id="message" role="status"></p>
    <?php if (!$isAdmin): ?>
      <div class="card narrow">
        <h2>Admin Login</h2>
        <label class="field">Email<input id="username" type="email" value="<?= e(is_string($_COOKIE['RememberedAdmin'] ?? null) ? $_COOKIE['RememberedAdmin'] : '') ?>"></label>
        <label class="field">Password<input id="password" type="password"></label>
        <label><input id="remember" type="checkbox"> Remember my email</label>
        <button id="loginBtn" class="btn btn-primary wide">Login</button>
      </div>
    <?php else: ?>
      <p><a class="btn btn-outline" href="index.php?r=admin/sellers">Manage sellers</a>
        <a class="btn btn-outline" href="index.php?r=delivery/dashboard">Manage deliveries</a></p>
      <h2>Discounts</h2>
      <div class="card table"><table>
        <tr><th>Product</th><th>Price</th><th>Discount %</th><th></th></tr>
        <?php foreach ($products as $p): ?>
          <tr><td><?= htmlspecialchars($p['name']) ?></td><td>$<?= number_format($p['price'], 2) ?></td>
            <td><input type="number" min="0" max="90" value="<?= (int) $p['discount'] ?>"></td>
            <td><button class="btn btn-primary save" data-id="<?= (int) $p['id'] ?>">Save</button></td></tr>
        <?php endforeach; ?>
      </table></div>
      <h2>Subscribers (<?= count($subscribers) ?>)</h2>
      <div class="card table"><table>
        <tr><th>Email</th><th>Preference</th><th>Date</th></tr>
        <?php foreach ($subscribers as $s): ?>
          <tr><td><?= htmlspecialchars($s['email']) ?></td><td><?= htmlspecialchars($s['preference']) ?></td><td><?= htmlspecialchars($s['created_at']) ?></td></tr>
        <?php endforeach; ?>
      </table></div>
      <button id="logoutBtn" class="btn btn-outline">Logout</button>
    <?php endif; ?>
  </main>
  <script>
    async function post(route, body) {
      let res;
      try {
        res = await (await fetch("index.php?r=" + route, {
        method: "POST",
        headers: { "Content-Type": "application/json", "X-CSRF-Token": document.querySelector('meta[name="csrf-token"]').content },
        body: JSON.stringify(body)
        })).json();
      } catch (e) {
        res = { success: false, message: "The server sent an invalid reply. Check that Apache and MySQL are running." };
      }
      if (res.success) location.reload();
      else document.getElementById("message").textContent = res.message;
    }
    document.getElementById("loginBtn")?.addEventListener("click", function () {
      post("api/admin/login", { username: document.getElementById("username").value, password: document.getElementById("password").value, remember: document.getElementById("remember").checked ? "1" : "" });
    });
    document.getElementById("password")?.addEventListener("keydown", function (e) {
      if (e.key === "Enter") document.getElementById("loginBtn").click();
    });
    document.getElementById("logoutBtn")?.addEventListener("click", function () { post("api/admin/logout", {}); });
    document.querySelectorAll(".save").forEach(function (b) {
      b.addEventListener("click", function () {
        post("api/admin/discount", { id: b.dataset.id, discount: b.closest("tr").querySelector("input").value });
      });
    });
  </script>
</body>
</html>
