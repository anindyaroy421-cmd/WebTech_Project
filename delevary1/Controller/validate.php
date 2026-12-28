<?php
require_once __DIR__ . "/../auth.php";
postOnly();
require_once __DIR__ . "/../Model/Partner.php";

$errors = [];
$password = $_POST["password"] ?? "";
if (strlen($password) < 6) {
    $errors["password"] = "Password must be at least 6 characters.";
}

$name = textInput($_POST, "name");
$phone = textInput($_POST, "Phone");
$vehicle = textInput($_POST, "vehicle");
$address = textInput($_POST, "address");
$availability = textInput($_POST, "availability");
$experience = textInput($_POST, "experience");
$gender = textInput($_POST, "gender");
$confirm = textInput($_POST, "confirm");

// Name validation
if ($name === "") {
    $errors["name"] = "Name is required.";
} elseif (strlen($name) > 100 || !preg_match("/^[\\p{L} '.-]+$/u", $name)) {
    $errors["name"] = "Only letters, spaces, ' . and - allowed.";
}

// Phone validation: 11-digit Bangladeshi mobile number, e.g. 01712345678
if ($phone === "") {
    $errors["Phone"] = "Phone number required.";
} elseif (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
    $errors["Phone"] = "Enter a valid 11-digit number (01XXXXXXXXX).";
} elseif (phoneExists($phone)) {
    $errors["Phone"] = "This phone number is already registered.";
}

// Choice validation: accept only the values listed in the Model.
if (!in_array($vehicle, $vehicleOptions, true)) {
    $errors["vehicle"] = "Vehicle name required.";
}
if ($address === "") {
    $errors["address"] = "City is required.";
} elseif (strlen($address) > 255) {
    $errors["address"] = "Address is too long.";
}
if (!in_array($availability, $availabilityOptions, true)) {
    $errors["availability"] = "Select your availability.";
}
if (!in_array($experience, $experienceOptions, true)) {
    $errors["experience"] = "Select your experience.";
}
if (!in_array($gender, $genderOptions, true)) {
    $errors["gender"] = "Select a gender.";
}
if ($confirm !== "yes") {
    $errors["confirm"] = "Please confirm the form.";
}

// Save and redirect (Post/Redirect/Get), or show the form again with errors.
if (empty($errors)) {
    if (registerPartner($name, $phone, $password, $vehicle, $address,
        $availability, $experience, $gender)) {
        if (isset($_SESSION["LoggedInId"])) {
            $_SESSION["DashboardMessage"] = "Delivery partner registered.";
            header("Location: ../View/dashboard.php");
            exit;
        }
        $_SESSION["FormMessage"] = "Registration successful. Thank you for joining!";
        header("Location: ../View/register.php");
        exit;
    }
    $errors["Form"] = "Could not save. Check the phone number.";
}
require __DIR__ . "/../View/register.php";
