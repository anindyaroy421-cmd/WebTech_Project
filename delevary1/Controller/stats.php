<?php
// API endpoint: partner counts for the dashboard cards. Returns a JSON object.
require_once __DIR__ . "/../auth.php";
header("Content-Type: application/json; charset=UTF-8");
header("Cache-Control: no-store");
if (!isset($_SESSION["LoggedInId"]) || ($_SESSION["Role"] ?? "") === "partner") {
    http_response_code(403);
    echo json_encode(["error" => "Access denied."]);
    exit;
}
require_once __DIR__ . "/../Model/Partner.php";

echo json_encode(getPartnerStats());
