<?php
require_once __DIR__ . "/../auth.php";
requirePartnerLogin();
require_once __DIR__ . "/../Model/Delivery.php";

$partnerId = $_SESSION["LoggedInId"];
$partner = getPartner($partnerId);
if (!$partner) {
    session_destroy();
    header("Location: loginPartner.php");
    exit;
}
$stats = getPartnerStats();
$deliveries = getDeliveries($partnerId);
$mine = countByStatus($deliveries);

$message = $_SESSION["PartnerMessage"] ?? "";
unset($_SESSION["PartnerMessage"]);

$subtitle = "Partner Dashboard";
require __DIR__ . "/header.php";
?>

    <div class="dashboard">
        <h2 class="dash-title">Welcome, <?= e($partner["name"] ?? "Partner") ?>!</h2>
        <p class="dash-sub">Your delivery partner portal.</p>
        <p class="success"><?= e($message) ?></p>

        <?php require __DIR__ . "/deliveries.php"; ?>

        <h2>All Partners</h2>
        <div class="dash-cards partner-cards">
            <div class="dash-card active">
                <div class="card-top">
                    <span>Active</span>
                    <span class="icon green"></span>
                </div>
                <h3><?= e($stats["active"]) ?></h3>
                <p>Active partners</p>
            </div>
            <div class="dash-card failed">
                <div class="card-top">
                    <span>Non Active</span>
                    <span class="icon red"></span>
                </div>
                <h3><?= e($stats["nonActive"]) ?></h3>
                <p>Non active partners</p>
            </div>
            <div class="dash-card pending">
                <div class="card-top">
                    <span>Part Time</span>
                    <span class="icon orange"></span>
                </div>
                <h3><?= e($stats["partTime"]) ?></h3>
                <p>Part time partners</p>
            </div>
            <div class="dash-card completed">
                <div class="card-top">
                    <span>Full Time</span>
                    <span class="icon green"></span>
                </div>
                <h3><?= e($stats["fullTime"]) ?></h3>
                <p>Full time partners</p>
            </div>
            <div class="dash-card active">
                <div class="card-top">
                    <span>Bike</span>
                    <span class="icon blue"></span>
                </div>
                <h3><?= e($stats["bike"]) ?></h3>
                <p>Partners with a bike</p>
            </div>
            <div class="dash-card revenue">
                <div class="card-top">
                    <span>Cycle</span>
                    <span class="icon purple"></span>
                </div>
                <h3><?= e($stats["cycle"]) ?></h3>
                <p>Partners with a cycle</p>
            </div>
        </div>

        <div style="margin-top: 30px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); position: relative;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <h3>Partner Profile Information</h3>
                <a href="../View/partnerRegister.php" class="register-btn" style="padding: 6px 14px; text-decoration: none; font-size: 14px;">Update Information</a>
            </div>

            <table class="form-table" style="width: 100%;">
                <tr>
                    <td><strong>Status:</strong></td>
                    <td><?= e($partner["status"] ?? "") ?></td>
                </tr>
                <tr>
                    <td><strong>Full Name:</strong></td>
                    <td><?= e($partner["name"] ?? "") ?></td>
                </tr>
                <tr>
                    <td><strong>Phone Number:</strong></td>
                    <td><?= e($partner["phone"] ?? "") ?></td>
                </tr>
                <tr>
                    <td><strong>City/Area:</strong></td>
                    <td><?= e($partner["address"] ?? "") ?></td>
                </tr>
                <tr>
                    <td><strong>Vehicle:</strong></td>
                    <td><?= e($partner["vehicle"] ?? "") ?></td>
                </tr>
                <tr>
                    <td><strong>Availability:</strong></td>
                    <td><?= e($partner["availability"] ?? "") ?></td>
                </tr>
                <tr>
                    <td><strong>Experience:</strong></td>
                    <td><?= e($partner["experience"] ?? "") ?></td>
                </tr>
                <tr>
                    <td><strong>Gender:</strong></td>
                    <td><?= e($partner["gender"] ?? "") ?></td>
                </tr>
            </table>
        </div>

        <form action="../Controller/deleteAccount.php" method="post" style="margin-top: 24px;"
            onsubmit="return confirm('Remove your account permanently?')">
            <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
            <button type="submit" class="danger">Remove My Account</button>
        </form>
    </div>

<?php require __DIR__ . "/footer.php"; ?>
