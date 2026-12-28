<?php
require_once __DIR__ . "/../auth.php";
requirePartnerLogin();
require_once __DIR__ . "/../Model/Partner.php";

$partnerId = $_SESSION["LoggedInId"];
$partner = getPartner($partnerId);
if (!$partner) { die("Partner not found."); }

$message = $message ?? "";
$subtitle = "Update Profile";
require __DIR__ . "/header.php";
?>

    <div class="dashboard">
        <h2 class="dash-title">Update Profile Information</h2>
        <p class="dash-sub">Edit your partner account details.</p>
        <p class="error"><?= e($message) ?></p>

        <form action="../Controller/updatePartnerProfileValidation.php" method="post">
            <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
            <table class="form-table" style="width: 100%;">
                <tr>
                    <td><label for="name">Full Name</label></td>
                    <td>
                        <input type="text" id="name" name="name" maxlength="100" value="<?= e($partner["name"]) ?>">
                    </td>
                </tr>
                <tr>
                    <td><label for="phone">Phone</label></td>
                    <td>
                        <input type="text" id="phone" name="phone" maxlength="11" value="<?= e($partner["phone"]) ?>">
                    </td>
                </tr>
                <tr>
                    <td><label for="vehicle">Vehicle</label></td>
                    <td>
                        <select id="vehicle" name="vehicle">
                            <?php foreach ($vehicleOptions as $option) { ?>
                                <option value="<?= e($option) ?>" <?php if ($partner["vehicle"] === $option) echo "selected"; ?>><?= e($option) ?></option>
                            <?php } ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td><label for="address">City/Area</label></td>
                    <td>
                        <textarea id="address" name="address" maxlength="255"><?= e($partner["address"]) ?></textarea>
                    </td>
                </tr>
                <tr>
                    <td><label>Availability</label></td>
                    <td>
                        <?php foreach ($availabilityOptions as $option) { ?>
                            <label class="option-box">
                                <input type="radio" name="availability" value="<?= e($option) ?>" <?php if ($partner["availability"] === $option) echo "checked"; ?>> <?= e($option) ?>
                            </label>
                        <?php } ?>
                    </td>
                </tr>
                <tr>
                    <td><label>Experience</label></td>
                    <td>
                        <?php foreach ($experienceOptions as $option) { ?>
                            <label class="option-box">
                                <input type="radio" name="experience" value="<?= e($option) ?>" <?php if ($partner["experience"] === $option) echo "checked"; ?>> <?= e($option) ?>
                            </label><br>
                        <?php } ?>
                    </td>
                </tr>
                <tr>
                    <td><label>Gender</label></td>
                    <td>
                        <div class="gender-options">
                            <?php foreach ($genderOptions as $option) { ?>
                                <label><input type="radio" name="gender" value="<?= e($option) ?>" <?php if ($partner["gender"] === $option) echo "checked"; ?>> <?= e($option) ?></label>
                            <?php } ?>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <button class="register-btn" type="submit">Update</button>
                        <a href="../View/partnerDashboard.php" style="margin-left: 15px; text-decoration: none; font-weight: bold; color: #1769aa;">Cancel</a>
                    </td>
                </tr>
            </table>
        </form>
    </div>

<?php require __DIR__ . "/footer.php"; ?>
