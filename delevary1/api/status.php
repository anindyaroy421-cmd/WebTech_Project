<?php
require_once __DIR__ . "/../Model/Delivery.php";
header("Content-Type: application/json");
header("Cache-Control: no-store");

$row = findCustomerDelivery((int) ($_GET["delivery_id"] ?? 0), (string) ($_GET["customer_phone"] ?? ""));
http_response_code($row ? 200 : 404);
echo json_encode($row ?: ["message" => "Delivery not found."]);
