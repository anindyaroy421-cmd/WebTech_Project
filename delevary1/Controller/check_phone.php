<?php
// AJAX endpoint: is this phone number already registered? Returns JSON.
require_once __DIR__ . "/../auth.php";
header("Content-Type: application/json; charset=UTF-8");
header("Cache-Control: no-store");
require_once __DIR__ . "/../Model/Partner.php";

$phone = textInput($_GET, "phone");
if (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid phone number."]);
    exit;
}
echo json_encode(["exists" => phoneExists($phone)]);
