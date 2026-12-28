<?php
require_once __DIR__ . "/../auth.php";
postOnly();
require_once __DIR__ . "/../Model/Authentication.php";

$partnerPhone = textInput($_POST, "PartnerPhone");
$partnerPassword = $_POST["PartnerPassword"] ?? "";
$account = null;
if (is_string($partnerPassword) && is_string($partnerPhone)) {
    $account = authenticatePartner($partnerPhone, $partnerPassword);
}
if (!$account) {
    $_SESSION["LoginError"] = "Wrong phone or password.";
    $_SESSION["LoginPhone"] = $partnerPhone;
    header("Location: ../View/loginPartner.php");
    exit;
}

// New session ID after login, then keep only the logged-in account.
session_regenerate_id(true);
$_SESSION = [];
$_SESSION["LoggedInId"] = $account["id"];
$_SESSION["LoggedInUsername"] = $account["name"];
$_SESSION["Role"] = "partner";

// Cookie stores only the username (never the password) for 7 days.
if (isset($_POST["RememberUsername"])) {
    setcookie("RememberedUsername", $account["phone"],
        time() + 86400 * 7, $projectPath, "", false, true);
} else {
    setcookie("RememberedUsername", "", time() - 3600,
        $projectPath, "", false, true);
}
header("Location: ../View/partnerDashboard.php");
exit;
