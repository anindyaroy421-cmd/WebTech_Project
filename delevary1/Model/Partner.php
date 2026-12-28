<?php
require_once __DIR__ . "/Database.php";

// Allowed choices. The form, the Controller and the database use the same values.
$statusOptions = ["Active", "Non Active"];
$vehicleOptions = ["Cycle", "Bike", "Walking", "Drone", "Robot"];
$availabilityOptions = ["Part Time", "Full Time", "Flexible"];
$experienceOptions = ["Fresher", "1-2 Years", "3-5 Years", "5+ Years"];
$genderOptions = ["Male", "Female", "Others"];

function registerPartner($name, $phone, $password, $vehicle, $address,
    $availability, $experience, $gender, $status = "Active") {
    global $conn;
    $stmt = $conn->prepare(
        "INSERT INTO delivery_partners (name, phone, password_hash, vehicle,
        address, availability, experience, gender, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    if (!$stmt) { return false; }
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt->bind_param("sssssssss", $name, $phone, $hash, $vehicle,
        $address, $availability, $experience, $gender, $status);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

function phoneExists($phone) {
    global $conn;
    $stmt = $conn->prepare("SELECT id FROM delivery_partners WHERE phone = ?");
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("s", $phone);
    if (!$stmt->execute()) { databaseError(); }
    $result = $stmt->get_result();
    if (!$result) { databaseError(); }
    $exists = $result->num_rows > 0;
    $stmt->close();
    return $exists;
}

function databaseError() {
    http_response_code(500);
    die("Database operation failed.");
}

function getPartners($search = "") {
    global $conn;
    if ($search === "") {
        $result = $conn->query(
            "SELECT id, name, phone, vehicle, address, availability, experience
             FROM delivery_partners WHERE status <> 'Removed' ORDER BY id"
        );
        if (!$result) { databaseError(); }
        return $result;
    }
    $pattern = "%" . $search . "%";
    $stmt = $conn->prepare(
        "SELECT id, name, phone, vehicle, address, availability, experience
         FROM delivery_partners
         WHERE status <> 'Removed' AND (name LIKE ? OR phone LIKE ? OR address LIKE ?)
         ORDER BY id"
    );
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("sss", $pattern, $pattern, $pattern);
    if (!$stmt->execute()) { databaseError(); }
    $result = $stmt->get_result();
    if (!$result) { databaseError(); }
    $stmt->close();
    return $result;
}

function getPartner($id) {
    global $conn;
    $stmt = $conn->prepare(
        "SELECT id, name, phone, vehicle, address, availability, experience, gender, status
         FROM delivery_partners WHERE id = ? AND status <> 'Removed'"
    );
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("i", $id);
    if (!$stmt->execute()) { databaseError(); }
    $result = $stmt->get_result();
    if (!$result) { databaseError(); }
    $partner = $result->fetch_assoc();
    $stmt->close();
    return $partner;
}

function updatePartner($id, $name, $phone, $vehicle) {
    global $conn;

    $stmt = $conn->prepare(
        "UPDATE delivery_partners SET name = ?, phone = ?, vehicle = ? WHERE id = ? AND status <> 'Removed'"
    );

    if (!$stmt) {
        return false;
    }

    $stmt->bind_param("sssi", $name, $phone, $vehicle, $id);

    $ok = $stmt->execute();

    $stmt->close();

    return $ok;
}

function updatePartnerFull($id, $name, $phone, $vehicle, $address, $availability, $experience, $gender) {
    global $conn;
    $stmt = $conn->prepare(
        "UPDATE delivery_partners SET name = ?, phone = ?, vehicle = ?, address = ?, availability = ?, experience = ?, gender = ?
         WHERE id = ? AND status <> 'Removed'"
    );
    if (!$stmt) { return false; }
    $stmt->bind_param("sssssssi", $name, $phone, $vehicle, $address, $availability, $experience, $gender, $id);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

function updatePartnerStatus($id, $status) {
    global $conn;
    $stmt = $conn->prepare("UPDATE delivery_partners SET status = ? WHERE id = ? AND status <> 'Removed'");
    if (!$stmt) { return false; }
    $stmt->bind_param("si", $status, $id);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

// "Remove" keeps the row, so delivery history and admin counts stay.
// The phone is freed for a new registration and the old login stops working.
function deletePartner($id) {
    global $conn;
    $rides = $conn->prepare("UPDATE deliveries SET status = 'Cancelled', cancelled_by = 'Removed account'
        WHERE partner_id = ? AND status = 'Pending'");
    $stmt = $conn->prepare("UPDATE delivery_partners
        SET status = 'Removed', phone = CONCAT('X', id), password_hash = '' WHERE id = ?");
    if (!$rides || !$stmt) { return false; }
    $rides->bind_param("i", $id);
    $stmt->bind_param("i", $id);
    return $rides->execute() && $stmt->execute();
}

// Counts used by the dashboard cards.
function getPartnerStats() {
    global $conn;
    $result = $conn->query(
        "SELECT COUNT(*) AS total,
            SUM(availability = 'Full Time') AS fullTime,
            SUM(availability = 'Part Time') AS partTime,
            SUM(availability = 'Flexible') AS flexible,
            SUM(experience = 'Fresher') AS fresher,
            SUM(status = 'Active') AS active,
            SUM(status = 'Non Active') AS nonActive,
            SUM(vehicle = 'Bike') AS bike,
            SUM(vehicle = 'Cycle') AS cycle
         FROM delivery_partners WHERE status <> 'Removed'"
    );
    if (!$result) { databaseError(); }
    $row = $result->fetch_assoc();
    // SUM() returns NULL when the table is empty, so convert to numbers.
    return [
        "total" => (int) $row["total"],
        "fullTime" => (int) $row["fullTime"],
        "partTime" => (int) $row["partTime"],
        "flexible" => (int) $row["flexible"],
        "fresher" => (int) $row["fresher"],
        "active" => (int) $row["active"],
        "nonActive" => (int) $row["nonActive"],
        "bike" => (int) $row["bike"],
        "cycle" => (int) $row["cycle"]
    ];
}
