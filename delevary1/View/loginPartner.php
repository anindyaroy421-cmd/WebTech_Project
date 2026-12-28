<?php
require_once __DIR__ . "/../auth.php";
$loginError = $_SESSION["LoginError"] ?? "";
$partnerPhone = $_SESSION["LoginPhone"] ??
    textInput($_COOKIE, "RememberedUsername");
unset($_SESSION["LoginError"], $_SESSION["LoginPhone"]);
$subtitle = "Partner Login";
require __DIR__ . "/header.php";
?>

    <div class="login-box">
        <h2>Delivery Partner Login</h2>
        <p class="error"><?= e($loginError) ?></p>
        <form action="../Controller/loginPartnerValidation.php" method="post">
            <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
            <label for="PartnerPhone">Phone</label>
            <input type="text" id="PartnerPhone" name="PartnerPhone" maxlength="11"
                value="<?= e($partnerPhone) ?>">
            <label for="PartnerPassword">Password</label>
            <input type="password" id="PartnerPassword" name="PartnerPassword" maxlength="72">
            <label class="confirm">
                <input type="checkbox" name="RememberUsername" value="yes">
                Remember my username
            </label>
            <button class="register-btn" type="submit">Login</button>
        </form>
    </div>

<?php require __DIR__ . "/footer.php"; ?>
