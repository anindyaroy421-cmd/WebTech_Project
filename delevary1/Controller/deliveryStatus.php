<?php
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/Delivery.php";
header("Content-Type: application/json");
header("Cache-Control: no-store");
$role = $_SESSION["Role"] ?? "";
if ($role !== "partner") {
    http_response_code(403);
    exit(json_encode(["message" => "Please log in."]));
}
postOnly();
$status = textInput($_POST, "status");
$ok = in_array($status, ["Delivered", "Cancelled"], true)
    && closeDelivery((int) textInput($_POST, "id"), (int) $_SESSION["LoggedInId"], $status);
echo json_encode(["success" => $ok, "message" => $ok ? "Delivery updated." : "This delivery is already closed."]);
