<?php require __DIR__ . "/header.php"; ?>

    <div class="login-box">
        <h2>Edit Delivery Partner</h2>
        <p class="error"><?= e($message) ?></p>
        <form action="index.php?r=delivery/update&amp;id=<?= e($id) ?>" method="post">
            <input type="hidden" name="token" value="<?= e($_SESSION['csrf']) ?>">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" maxlength="100"
                value="<?= e($partner["name"]) ?>">
            <label for="Phone">Phone</label>
            <input type="text" id="Phone" name="phone" maxlength="11"
                value="<?= e($partner["phone"]) ?>">
            <label for="vehicle">Vehicle</label>
            <select id="vehicle" name="vehicle">
                <?php foreach (Partner::VEHICLES as $option) { ?>
                    <option value="<?= e($option) ?>"
                        <?php if ($partner["vehicle"] === $option) echo "selected"; ?>><?= e($option) ?></option>
                <?php } ?>
            </select>
            <button class="register-btn" type="submit">Update</button>
            <a href="index.php?r=delivery/dashboard">Cancel</a>
        </form>
    </div>

<?php require __DIR__ . "/footer.php"; ?>
