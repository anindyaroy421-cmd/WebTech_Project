<?php
require_once __DIR__ . "/../auth.php";
postOnly();
require_once __DIR__ . "/../Model/Authentication.php";

$adminUsername = textInput($_POST, "AdminUsername");
$adminPassword = $_POST["AdminPassword"] ?? "";
$account = null;
if (is_string($adminPassword)) {
    $account = authenticateAdmin($adminUsername, $adminPassword);
}
if (!$account) {
    $_SESSION["LoginError"] = "Wrong username or password.";
    $_SESSION["LoginUsername"] = $adminUsername;
    header("Location: ../View/login.php");
    exit;
}

// New session ID after login, then keep only the logged-in account.
session_regenerate_id(true);
$_SESSION = [];
$_SESSION["LoggedInId"] = $account["id"];
$_SESSION["LoggedInUsername"] = $account["username"];
$_SESSION["Role"] = "admin";

// Cookie stores only the username (never the password) for 7 days.
if (isset($_POST["RememberUsername"])) {
    setcookie("RememberedUsername", $account["username"],
        time() + 86400 * 7, $projectPath, "", false, true);
} else {
    setcookie("RememberedUsername", "", time() - 3600,
        $projectPath, "", false, true);
}
header("Location: ../View/dashboard.php");
exit;
