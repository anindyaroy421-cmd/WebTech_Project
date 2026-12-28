<?php
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/Partner.php";

// A logged-in partner updates their own record. Everyone else registers a new one.
$isPartner = isset($_SESSION["LoggedInId"]) && ($_SESSION["Role"] ?? "") === "partner";
$current = $isPartner ? getPartner($_SESSION["LoggedInId"]) : null;
if ($isPartner && !$current) { die("Partner not found."); }

// The Controller passes $old and $errors when validation fails.
$old = $old ?? $current ?? ["status" => "Active"];
$errors = $errors ?? [];
$formMessage = $_SESSION["FormMessage"] ?? "";
unset($_SESSION["FormMessage"]);

$choices = [
    "status" => ["Status", $statusOptions],
    "availability" => ["Availability", ["Part Time", "Full Time"]],
    "vehicle" => ["Vehicle", ["Bike", "Cycle"]]
];

$subtitle = "Partner Register";
require __DIR__ . "/header.php";
?>

    <p class="success"><?= e($formMessage) ?></p>

    <div class="login-box">
        <h2><?= $isPartner ? "Update Your Information" : "Partner Register" ?></h2>
        <p class="error"><?= e($errors["form"] ?? "") ?></p>

        <form id="partner-form" action="../Controller/partnerRegisterValidation.php" method="post">
            <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">

            <?php foreach ($choices as $field => [$title, $options]) { ?>
                <label><?= e($title) ?></label>
                <?php foreach ($options as $option) { ?>
                    <label class="option-box choice" style="display: inline-block;">
                        <input type="radio" name="<?= e($field) ?>" value="<?= e($option) ?>" required
                            <?php if (($old[$field] ?? "") === $option) echo "checked"; ?>> <?= e($option) ?>
                    </label>
                <?php } ?>
                <span class="error"><?= e($errors[$field] ?? "") ?></span>
            <?php } ?>

            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" maxlength="100" required
                value="<?= e($old["name"] ?? "") ?>">
            <span class="error"><?= e($errors["name"] ?? "") ?></span>

            <label for="<?= $isPartner ? "phone" : "Phone" ?>">Phone</label>
            <input type="text" id="<?= $isPartner ? "phone" : "Phone" ?>" name="phone" maxlength="11" required
                value="<?= e($old["phone"] ?? "") ?>">
            <?php if (!$isPartner) { ?><span id="phoneMessage"></span><?php } ?>
            <span class="error"><?= e($errors["phone"] ?? "") ?></span>

            <?php if (!$isPartner) { ?>
                <label for="password">Password</label>
                <input type="password" id="password" name="password" minlength="6" maxlength="72" required>
                <span class="error"><?= e($errors["password"] ?? "") ?></span>
            <?php } ?>

            <label for="address">City/Area</label>
            <textarea id="address" name="address" maxlength="255" required><?= e($old["address"] ?? "") ?></textarea>
            <span class="error"><?= e($errors["address"] ?? "") ?></span>

            <label for="experience">Delivery Experience</label>
            <select id="experience" name="experience" required>
                <option value="">Select Experience</option>
                <?php foreach ($experienceOptions as $option) { ?>
                    <option value="<?= e($option) ?>"
                        <?php if (($old["experience"] ?? "") === $option) echo "selected"; ?>><?= e($option) ?></option>
                <?php } ?>
            </select>
            <span class="error"><?= e($errors["experience"] ?? "") ?></span>

            <label>Gender</label>
            <?php foreach ($genderOptions as $option) { ?>
                <label class="option-box choice" style="display: inline-block;">
                    <input type="radio" name="gender" value="<?= e($option) ?>" required
                        <?php if (($old["gender"] ?? "") === $option) echo "checked"; ?>> <?= e($option) ?>
                </label>
            <?php } ?>
            <span class="error"><?= e($errors["gender"] ?? "") ?></span>

            <div>
                <button class="register-btn" type="submit"><?= $isPartner ? "Update" : "Register" ?></button>
            </div>
        </form>
    </div>

<?php require __DIR__ . "/footer.php"; ?>
