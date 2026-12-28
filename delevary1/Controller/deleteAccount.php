<?php
require_once __DIR__ . "/../auth.php";
requirePartnerLogin();
postOnly();
require_once __DIR__ . "/../Model/Partner.php";

if (deletePartner($_SESSION["LoggedInId"])) {
    $_SESSION = [];
    session_destroy();
    header("Location: ../View/register.php");
    exit;
}
$_SESSION["PartnerMessage"] = "Could not remove the account.";
header("Location: ../View/partnerDashboard.php");
