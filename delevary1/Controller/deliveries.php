<?php
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/Delivery.php";
header("Content-Type: application/json");
header("Cache-Control: no-store");
$role = $_SESSION["Role"] ?? "";
if ($role !== "admin" && $role !== "partner") {
    http_response_code(403);
    exit(json_encode(["message" => "Please log in."]));
}
if ($role === "partner" && !getPartner($_SESSION["LoggedInId"])) {
    http_response_code(403);
    exit(json_encode(["message" => "This account was removed."]));
}
$rows = getDeliveries($role === "partner" ? (int) $_SESSION["LoggedInId"] : 0);
echo json_encode(["role" => $role, "totals" => countByStatus($rows), "rows" => $rows]);
