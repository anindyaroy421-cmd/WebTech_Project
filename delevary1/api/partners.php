<?php
require_once __DIR__ . "/../Model/Delivery.php";
header("Content-Type: application/json");
echo json_encode(getActivePartners());
