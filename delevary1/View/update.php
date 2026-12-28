<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
require_once __DIR__ . "/../Model/Partner.php";

$id = $id ?? filter_var($_GET["id"] ?? 0, FILTER_VALIDATE_INT);
if (!$id || $id <= 0) { die("Invalid record ID."); }
$partner = getPartner($id);
if (!$partner) { die("Delivery partner not found."); }
$message = $message ?? "";
$subtitle = "Edit Delivery Partner";
require __DIR__ . "/header.php";
?>

    <div class="login-box">
        <h2>Edit Delivery Partner</h2>
        <p class="error"><?= e($message) ?></p>
        <form action="../Controller/update.php?id=<?= e($id) ?>" method="post">
            <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" maxlength="100"
                value="<?= e($partner["name"]) ?>">
            <label for="Phone">Phone</label>
            <input type="text" id="Phone" name="Phone" maxlength="11"
                value="<?= e($partner["phone"]) ?>">
            <label for="vehicle">Vehicle</label>
            <select id="vehicle" name="vehicle">
                <?php foreach ($vehicleOptions as $option) { ?>
                    <option value="<?= e($option) ?>"
                        <?php if ($partner["vehicle"] === $option) echo "selected"; ?>><?= e($option) ?></option>
                <?php } ?>
            </select>
            <button class="register-btn" type="submit">Update</button>
            <a href="../View/dashboard.php">Cancel</a>
        </form>
    </div>

<?php require __DIR__ . "/footer.php"; ?>
