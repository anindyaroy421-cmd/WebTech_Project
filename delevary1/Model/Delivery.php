<?php
require_once __DIR__ . "/Partner.php";

// Customer page: returns the new delivery id, or 0.
function createDelivery($partnerId, $name, $phone, $pickup, $dropoff) {
    global $conn;
    $stmt = $conn->prepare(
        "INSERT INTO deliveries (partner_id, customer_name, customer_phone, pickup, dropoff)
         SELECT id, ?, ?, ?, ? FROM delivery_partners WHERE id = ? AND status = 'Active'");
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("ssssi", $name, $phone, $pickup, $dropoff, $partnerId);
    return $stmt->execute() && $stmt->affected_rows === 1 ? $stmt->insert_id : 0;
}

// A partner can close only their own pending delivery.
function closeDelivery($id, $partnerId, $status) {
    global $conn;
    $by = $status === "Cancelled" ? "Delivery Man" : null;
    $stmt = $conn->prepare("UPDATE deliveries SET status = ?, cancelled_by = ?
        WHERE id = ? AND partner_id = ? AND status = 'Pending'");
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("ssii", $status, $by, $id, $partnerId);
    return $stmt->execute() && $stmt->affected_rows === 1;
}

// A customer can cancel a pending delivery made with their phone number.
function cancelByCustomer($id, $phone) {
    global $conn;
    $stmt = $conn->prepare("UPDATE deliveries SET status = 'Cancelled', cancelled_by = 'Customer'
        WHERE id = ? AND customer_phone = ? AND status = 'Pending'");
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("is", $id, $phone);
    return $stmt->execute() && $stmt->affected_rows === 1;
}

function findCustomerDelivery($id, $phone) {
    global $conn;
    $stmt = $conn->prepare("SELECT d.id, d.status, d.cancelled_by, p.name AS partner_name,
        p.phone AS partner_phone FROM deliveries d
        JOIN delivery_partners p ON p.id = d.partner_id
        WHERE d.id = ? AND d.customer_phone = ?");
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("is", $id, $phone);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// All deliveries for the admin, or one partner's deliveries.
function getDeliveries($partnerId = 0) {
    global $conn;
    $stmt = $conn->prepare("SELECT d.*, p.name AS partner_name FROM deliveries d
        JOIN delivery_partners p ON p.id = d.partner_id
        WHERE ? = 0 OR d.partner_id = ? ORDER BY d.id DESC");
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("ii", $partnerId, $partnerId);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function countByStatus($rows) {
    return array_merge(["Pending" => 0, "Delivered" => 0, "Cancelled" => 0],
        array_count_values(array_column($rows, "status")));
}

// Public list for the customer page: only active partners.
function getActivePartners() {
    global $conn;
    $result = $conn->query("SELECT id, name, phone, address, vehicle, availability
        FROM delivery_partners WHERE status = 'Active' ORDER BY name");
    if (!$result) { databaseError(); }
    return $result->fetch_all(MYSQLI_ASSOC);
}
