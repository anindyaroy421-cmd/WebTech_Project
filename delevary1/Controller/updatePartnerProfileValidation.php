<?php
require_once __DIR__ . "/../auth.php";
requirePartnerLogin();
postOnly();
require_once __DIR__ . "/../Model/Partner.php";

$partnerId = $_SESSION["LoggedInId"];
$name = textInput($_POST, "name");
$phone = textInput($_POST, "phone");
$vehicle = textInput($_POST, "vehicle");
$address = textInput($_POST, "address");
$availability = textInput($_POST, "availability");
$experience = textInput($_POST, "experience");
$gender = textInput($_POST, "gender");

if ($name === "" || $phone === "" || !in_array($vehicle, $vehicleOptions, true) || $address === "" || !in_array($availability, $availabilityOptions, true) || !in_array($experience, $experienceOptions, true) || !in_array($gender, $genderOptions, true)) {
    $message = "All fields are required and must be valid.";
    require __DIR__ . "/../View/updatePartnerProfile.php";
    exit;
}

if (updatePartnerFull($partnerId, $name, $phone, $vehicle, $address, $availability, $experience, $gender)) {
    $_SESSION["PartnerMessage"] = "Profile updated successfully.";
    $_SESSION["LoggedInUsername"] = $name;
    header("Location: ../View/partnerDashboard.php");
    exit;
}

$message = "Failed to update profile.";
require __DIR__ . "/../View/updatePartnerProfile.php";
exit;
