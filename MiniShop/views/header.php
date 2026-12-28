<?php $action = $_GET["action"] ?? "index"; ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Seller Registration - MiniShop</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <b>MiniShop</b>
    <nav>
      <a href="index.php?action=soon">Home / Customer</a>
      <a href="index.php" <?= in_array($action, ["index","edit"]) ? 'class="on"' : '' ?>>Seller</a>
      <a href="index.php?action=soon">Delivery</a>
      <a href="index.php?action=soon">Subscribe</a>
      <a href="index.php?action=login" <?= in_array($action, ["login","account"]) ? 'class="on"' : '' ?>><?= isset($_SESSION["SellerId"]) ? "My shop" : "Login" ?></a>
      <a href="index.php?action=admin" <?= in_array($action, ["admin","sellers"]) ? 'class="on"' : '' ?>>Admin</a>
    </nav>
    <span>Cart: <b><?= count($_SESSION["Cart"] ?? []) ?></b></span>
  </header>
  <main>
