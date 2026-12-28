<?php
// AJAX endpoint for live search on the admin dashboard. Returns a JSON array.
require_once __DIR__ . "/../auth.php";
header("Content-Type: application/json; charset=UTF-8");
header("Cache-Control: no-store");
if (!isset($_SESSION["LoggedInId"]) || ($_SESSION["Role"] ?? "") === "partner") {
    http_response_code(403);
    echo json_encode(["error" => "Access denied."]);
    exit;
}
require_once __DIR__ . "/../Model/Partner.php";

$search = textInput($_GET, "search");
$partners = [];
if ($search !== "") {
    $result = getPartners($search);
    while ($row = $result->fetch_assoc()) {
        $partners[] = ["id" => $row["id"], "name" => $row["name"],
            "phone" => $row["phone"], "vehicle" => $row["vehicle"]];
    }
}
echo json_encode($partners);
