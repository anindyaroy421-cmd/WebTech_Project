<?php
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/Partner.php";

// Empty on the first visit. The Controller fills them when validation fails.
$errors = $errors ?? [];
$name = $name ?? "";
$phone = $phone ?? "";
$password = $password ?? "";
$vehicle = $vehicle ?? "";
$address = $address ?? "";
$availability = $availability ?? "";
$experience = $experience ?? "";
$gender = $gender ?? "";

// One-time success message after a redirect (Post/Redirect/Get).
$formMessage = $_SESSION["FormMessage"] ?? "";
unset($_SESSION["FormMessage"]);

require __DIR__ . "/header.php";
?>

    <p class="success"><?= e($formMessage) ?></p>
    <p class="error"><?= e($errors["Form"] ?? "") ?></p>

    <form id="delivery-form" action="../Controller/validate.php" method="post" novalidate>
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
        <table class="form-table">

            <tr>
                <td><label for="name">Full Name</label></td>
                <td>
                    <input type="text" id="name" name="name" maxlength="100"
                        placeholder="Enter your name" value="<?= e($name) ?>">
                    <span id="nameError" class="error"><?= e($errors["name"] ?? "") ?></span>
                </td>
            </tr>

            <tr>
                <td><label for="Phone">Phone</label></td>
                <td>
                    <input type="text" id="Phone" name="Phone" maxlength="11"
                        placeholder="Enter your number" value="<?= e($phone) ?>">
                    <span id="phoneMessage"></span>
                    <span id="phoneError" class="error"><?= e($errors["Phone"] ?? "") ?></span>
                </td>
            </tr>

            <tr>
                <td><label for="password">Password</label></td>
                <td>
                    <input type="password" id="password" name="password"
                        maxlength="72" placeholder="Enter a password (min 6 characters)">
                    <span id="passwordError" class="error"><?= e($errors["password"] ?? "") ?></span>
                </td>
            </tr>

            <tr>
                <td><label for="vehicle">Vehicle</label></td>
                <td>
                    <select id="vehicle" name="vehicle">
                        <option value="">Select Vehicle</option>
                        <?php foreach ($vehicleOptions as $option) { ?>
                            <option value="<?= e($option) ?>"
                                <?php if ($vehicle === $option) echo "selected"; ?>><?= e($option) ?></option>
                        <?php } ?>
                    </select>
                    <span id="vehicleError" class="error"><?= e($errors["vehicle"] ?? "") ?></span>
                </td>
            </tr>

            <tr>
                <td><label for="address">City/Area</label></td>
                <td>
                    <textarea id="address" name="address" maxlength="255"
                        placeholder="Enter your Address"><?= e($address) ?></textarea>
                    <span id="cityError" class="error"><?= e($errors["address"] ?? "") ?></span>
                </td>
            </tr>
                        <!-- Work Availability -->
            <tr>
                <td><label>Work Availability</label></td>
                <td>
                    <?php foreach ($availabilityOptions as $option) { ?>
                        <label class="option-box">
                            <input type="radio" name="availability" value="<?= e($option) ?>"
                                <?php if ($availability === $option) echo "checked"; ?>> <?= e($option) ?>
                        </label>
                    <?php } ?>
                    <span id="availabilityError" class="error"><?= e($errors["availability"] ?? "") ?></span>
                </td>
            </tr>


            <tr>
                <td><label>Delivery Experience</label></td>
                <td>
                    <?php foreach ($experienceOptions as $option) { ?>
                        <label class="option-box">
                            <input type="radio" name="experience" value="<?= e($option) ?>"
                                <?php if ($experience === $option) echo "checked"; ?>> <?= e($option) ?>
                        </label>
                        <br>
                    <?php } ?>
                    <span id="experienceError" class="error"><?= e($errors["experience"] ?? "") ?></span>
                </td>
            </tr>


            <tr>
                <td><label>Gender</label></td>
                <td>
                    <div class="gender-options">
                        <?php foreach ($genderOptions as $option) { ?>
                            <label><input type="radio" name="gender" value="<?= e($option) ?>"
                                <?php if ($gender === $option) echo "checked"; ?>> <?= e($option) ?></label>
                        <?php } ?>
                    </div>
                    <span id="genderError" class="error"><?= e($errors["gender"] ?? "") ?></span>
                </td>
            </tr>

            <tr>
                <td colspan="2">
                    <label class="confirm">
                        <input type="checkbox" id="confirm" name="confirm" value="yes">
                        I have filled up the form correctly.
                    </label>
                    <span id="confirmError" class="error"><?= e($errors["confirm"] ?? "") ?></span>
                </td>
            </tr>

            <tr>
                <td colspan="2">
                    <button class="register-btn" type="submit">Register</button>
                </td>
            </tr>

        </table>
    </form>

<?php require __DIR__ . "/footer.php"; ?>
