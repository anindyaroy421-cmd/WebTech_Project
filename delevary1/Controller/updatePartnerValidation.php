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

$errors = [];

if ($name === "") {
    $errors["name"] = "Name is required.";
}
if ($phone === "" || !preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
    $errors["phone"] = "Enter a valid 11-digit phone number.";
}
if (!in_array($vehicle, $vehicleOptions, true)) {
    $errors["vehicle"] = "Select a valid vehicle.";
}
if ($address === "") {
    $errors["address"] = "Address is required.";
}
if (!in_array($availability, $availabilityOptions, true)) {
    $errors["availability"] = "Select availability.";
}
if (!in_array($experience, $experienceOptions, true)) {
    $errors["experience"] = "Select experience.";
}

if (empty($errors)) {
    if (updatePartnerFull($partnerId, $name, $phone, $vehicle, $address, $availability, $experience)) {
        $_SESSION["PartnerMessage"] = "Profile updated successfully.";
        $_SESSION["LoggedInUsername"] = $name;
        header("Location: ../View/partnerDashboard.php");
        exit;
    }
    $errors["form"] = "Failed to update profile.";
}

$_SESSION["PartnerErrors"] = $errors;
header("Location: ../View/partnerDashboard.php");
exit;
