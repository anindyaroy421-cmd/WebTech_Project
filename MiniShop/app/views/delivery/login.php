<?php require __DIR__ . "/header.php"; ?>

    <div class="login-box">
        <h2>Delivery Partner Login</h2>
        <p class="error"><?= e($loginError) ?></p>
        <form action="index.php?r=delivery/login" method="post">
            <input type="hidden" name="token" value="<?= e($_SESSION['csrf']) ?>">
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
