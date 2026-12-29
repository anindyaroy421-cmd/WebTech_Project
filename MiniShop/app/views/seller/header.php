<?php $route = $_GET['r'] ?? ''; ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Seller Registration - MiniShop</title>
  <link rel="stylesheet" href="assets/css/seller.css">
</head>
<body>
  <header>
    <b>MiniShop</b>
    <nav>
      <a href="index.php">Home</a>
      <a href="index.php?r=seller" <?= $route === 'seller' ? 'class="on"' : '' ?>>Register shop</a>
      <a href="index.php?r=delivery">Delivery</a>
      <a href="index.php?r=subscription">Subscribe</a>
      <a href="index.php?r=seller/login" <?= in_array($route, ['seller/login','seller/account']) ? 'class="on"' : '' ?>><?= !empty($_SESSION['seller_id']) ? 'My shop' : 'Seller login' ?></a>
      <a href="index.php?r=admin">Admin</a>
    </nav>
  </header>
  <main>
