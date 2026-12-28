<?php require __DIR__ . "/header.php"; ?>
<h3><?= $isAdmin ? "Admin login" : "Seller login" ?></h3>
<form method="post" action="index.php?action=<?= $isAdmin ? "admin" : "login" ?>">
  <?= csrf() ?>
  <div class="row"><label for="u">Email</label><input id="u" name="username" type="email" value="<?= e($username) ?>" required></div>
  <div class="row"><label for="p">Password</label><input id="p" name="password" type="password" required></div>
  <label class="check"><input type="checkbox" name="remember"> Remember my email</label>
  <p style="color:#d64545"><?= e($error) ?></p>
  <div class="actions"><button type="submit">Login</button></div>
</form>
<?php require __DIR__ . "/footer.php"; ?>
