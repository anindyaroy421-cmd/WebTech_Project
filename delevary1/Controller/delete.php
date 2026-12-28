<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
postOnly();
require_once __DIR__ . "/../Model/Partner.php";

$id = filter_var($_POST["id"] ?? 0, FILTER_VALIDATE_INT);
if (!$id || $id <= 0) { die("Invalid record ID."); }
if (!getPartner($id)) { die("Delivery partner not found."); }
if (deletePartner($id)) {
    $_SESSION["DashboardMessage"] = "Delivery partner deleted.";
} else {
    $_SESSION["DashboardMessage"] = "Delete failed.";
}
header("Location: ../View/dashboard.php");
exit;
