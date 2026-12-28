<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery</title>
    <link rel="stylesheet" href="../assets/delivery.css?v=<?= filemtime(__DIR__ . "/../assets/delivery.css") ?>">
    <script src="../assets/validation.js?v=<?= filemtime(__DIR__ . "/../assets/validation.js") ?>" defer></script>
</head>
<body>

    <div class="header-section">
        <h1 id="page-title">Welcome To Delivery Page</h1>
        <p class="subtitle"><?= e($subtitle ?? "Join as Delivery Partner") ?></p>
    </div>

    <nav class="top-nav">
        <?php if (isset($_SESSION["LoggedInId"])) { ?>
            <?php $dashLink = (isset($_SESSION["Role"]) && $_SESSION["Role"] === "partner") ? "../View/partnerDashboard.php" : "../View/dashboard.php"; ?>
            <a href="<?= e($dashLink) ?>">Dashboard</a>
            <a href="../View/partnerRegister.php">Partner Register</a>
            <span>Logged in as <?= e($_SESSION["LoggedInUsername"]) ?></span>
            <form class="inline" action="../Controller/logout.php" method="post">
                <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                <button type="submit">Logout</button>
            </form>
        <?php } else { ?>
            <a href="../View/login.php">Admin Login</a>
            <a href="../View/loginPartner.php">Partner Login</a>
            <a href="../View/partnerRegister.php">Partner Register</a>
        <?php } ?>
    </nav>
