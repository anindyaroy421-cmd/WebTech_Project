<?php
require_once __DIR__ . "/../auth.php";
$loginError = $_SESSION["LoginError"] ?? "";
$adminUsername = $_SESSION["LoginUsername"] ??
    textInput($_COOKIE, "RememberedUsername");
unset($_SESSION["LoginError"], $_SESSION["LoginUsername"]);
$subtitle = "Admin Login";
require __DIR__ . "/header.php";
?>

    <div class="login-box">
        <h2>Admin Login</h2>
        <p class="error"><?= e($loginError) ?></p>
        <form action="../Controller/loginValidation.php" method="post">
            <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
            <label for="AdminUsername">Username</label>
            <input type="text" id="AdminUsername" name="AdminUsername" maxlength="50"
                value="<?= e($adminUsername) ?>">
            <label for="AdminPassword">Password</label>
            <input type="password" id="AdminPassword" name="AdminPassword" maxlength="72">
            <label class="confirm">
                <input type="checkbox" name="RememberUsername" value="yes">
                Remember my username
            </label>
            <button class="register-btn" type="submit">Login</button>
        </form>
    </div>

<?php require __DIR__ . "/footer.php"; ?>
