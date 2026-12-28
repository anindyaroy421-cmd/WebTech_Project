<?php
require_once __DIR__ . "/../Model/Delivery.php";
header("Content-Type: application/json");
header("Cache-Control: no-store");

$ok = $_SERVER["REQUEST_METHOD"] === "POST"
    && cancelByCustomer((int) ($_POST["delivery_id"] ?? 0), (string) ($_POST["customer_phone"] ?? ""));
http_response_code($ok ? 200 : 409);
echo json_encode(["success" => $ok, "message" => $ok ? "Ride cancelled." : "This ride cannot be cancelled."]);
