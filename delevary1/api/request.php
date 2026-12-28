<?php
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/Delivery.php";
header("Content-Type: application/json");

function reply($code, $ok, $message, $extra = []) {
    http_response_code($code);
    echo json_encode(["success" => $ok, "message" => $message] + $extra);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") { reply(405, false, "POST required."); }

$name = textInput($_POST, "customer_name");
$phone = textInput($_POST, "customer_phone");
$pickup = textInput($_POST, "pickup");
$dropoff = textInput($_POST, "dropoff");

if ($name === "" || strlen($name) > 100 || !preg_match("/^01[3-9][0-9]{8}$/", $phone)
    || $pickup === "" || strlen($pickup) > 255 || $dropoff === "" || strlen($dropoff) > 255) {
    reply(422, false, "Fill in every field with a valid phone number.");
}
$id = createDelivery((int) textInput($_POST, "partner_id"), $name, $phone, $pickup, $dropoff);
if (!$id) {
    reply(409, false, "This delivery partner is not available.");
}
reply(201, true, "Request sent.", ["delivery_id" => $id]);
