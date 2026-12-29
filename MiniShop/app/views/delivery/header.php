<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery</title>
    <link rel="stylesheet" href="assets/css/delivery.css">
    <script src="assets/js/delivery.js" defer></script>
</head>
<body>

    <div class="header-section">
        <h1 id="page-title">Welcome To Delivery Page</h1>
        <p class="subtitle"><?= e($subtitle ?? "Join as Delivery Partner") ?></p>
    </div>

    <nav class="top-nav">
        <a href="index.php">Home</a>
        <a href="index.php?r=seller">Seller</a>
        <a href="index.php?r=delivery">Partner Register</a>
        <?php if (!empty($_SESSION['partner_id'])) { ?>
            <a href="index.php?r=delivery/account">My Dashboard</a>
            <form class="inline" action="index.php?r=delivery/logout" method="post">
                <?= csrfField() ?><button type="submit">Logout</button>
            </form>
        <?php } else { ?>
            <a href="index.php?r=delivery/login">Partner Login</a>
        <?php } ?>
        <a href="index.php?r=admin">Admin</a>
    </nav>
