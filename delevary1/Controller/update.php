<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
postOnly();
require_once __DIR__ . "/../Model/Partner.php";

$id = filter_var($_GET["id"] ?? 0, FILTER_VALIDATE_INT);
if (!$id || $id <= 0) { die("Invalid record ID."); }
if (!getPartner($id)) { die("Delivery partner not found."); }

$name = textInput($_POST, "name");
$phone = textInput($_POST, "Phone");
$vehicle = textInput($_POST, "vehicle");

if (strlen($name) > 100 ||
    !preg_match("/^[\\p{L} '.-]+$/u", $name) ||
    !preg_match("/^01[3-9][0-9]{8}$/", $phone) ||
    !in_array($vehicle, $vehicleOptions, true)) {
    $message = "Enter a valid name, 11-digit phone and vehicle.";
} elseif (updatePartner($id, $name, $phone, $vehicle)) {
    $_SESSION["DashboardMessage"] = "Delivery partner updated.";
    header("Location: ../View/dashboard.php");
    exit;
} else {
    // UNIQUE(phone) in the database makes the UPDATE fail for a duplicate.
    $message = "Update failed. This phone number may already be used.";
}
require __DIR__ . "/../View/update.php";
