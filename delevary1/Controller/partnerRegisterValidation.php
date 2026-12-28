<?php
require_once __DIR__ . "/../auth.php";
postOnly();
require_once __DIR__ . "/../Model/Partner.php";

$isPartner = isset($_SESSION["LoggedInId"]) && ($_SESSION["Role"] ?? "") === "partner";

$old = [];
foreach (["status", "availability", "vehicle", "name", "phone",
    "address", "experience", "gender"] as $key) {
    $old[$key] = textInput($_POST, $key);
}
$password = textInput($_POST, "password") === "" ? "" : $_POST["password"];

$errors = [];
if (!in_array($old["status"], $statusOptions, true)) {
    $errors["status"] = "Select your status.";
}
if (!in_array($old["availability"], ["Part Time", "Full Time"], true)) {
    $errors["availability"] = "Select your availability.";
}
if (!in_array($old["vehicle"], ["Bike", "Cycle"], true)) {
    $errors["vehicle"] = "Select your vehicle.";
}
if (strlen($old["name"]) > 100 || !preg_match("/^[\\p{L}\\p{M} '.-]+$/u", $old["name"])) {
    $errors["name"] = "Enter a valid name.";
}
if (!preg_match("/^01[3-9][0-9]{8}$/", $old["phone"])) {
    $errors["phone"] = "Enter a valid 11-digit number (01XXXXXXXXX).";
}
if (!$isPartner && strlen($password) < 6) {
    $errors["password"] = "Password must be at least 6 characters.";
}
if ($old["address"] === "" || strlen($old["address"]) > 255) {
    $errors["address"] = "Enter your city or area.";
}
if (!in_array($old["experience"], $experienceOptions, true)) {
    $errors["experience"] = "Select your experience.";
}
if (!in_array($old["gender"], $genderOptions, true)) {
    $errors["gender"] = "Select a gender.";
}

if (empty($errors) && $isPartner) {
    $id = $_SESSION["LoggedInId"];
    if (updatePartnerFull($id, $old["name"], $old["phone"], $old["vehicle"], $old["address"],
            $old["availability"], $old["experience"], $old["gender"])
        && updatePartnerStatus($id, $old["status"])) {
        $_SESSION["PartnerMessage"] = "Profile updated successfully.";
        $_SESSION["LoggedInUsername"] = $old["name"];
        header("Location: ../View/partnerDashboard.php");
        exit;
    }
    $errors["form"] = "Update failed. This phone number may already be used.";
} elseif (empty($errors)) {
    if (phoneExists($old["phone"])) {
        $errors["phone"] = "This phone number is already registered.";
    } elseif (registerPartner($old["name"], $old["phone"], $password, $old["vehicle"],
            $old["address"], $old["availability"], $old["experience"],
            $old["gender"], $old["status"])) {
        $_SESSION["FormMessage"] = "Registration successful. You can now use Partner Login.";
        header("Location: ../View/partnerRegister.php");
        exit;
    } else {
        $errors["form"] = "Could not save. Please try again.";
    }
}
require __DIR__ . "/../View/partnerRegister.php";
