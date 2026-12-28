<?php
require_once __DIR__ . "/Database.php";

function authenticatePartner($phone, $password) {
    global $conn;
    $stmt = $conn->prepare(
        "SELECT id, name, phone, password_hash FROM delivery_partners WHERE phone = ?"
    );
    if (!$stmt) { return null; }
    $stmt->bind_param("s", $phone);
    if (!$stmt->execute()) {
        $stmt->close();
        return null;
    }
    $result = $stmt->get_result();
    $account = $result ? $result->fetch_assoc() : null;
    $stmt->close();
    if ($account && password_verify($password, $account["password_hash"])) {
        return $account;
    }
    return null;
}

function authenticateAdmin($username, $password) {
    global $conn;
    $stmt = $conn->prepare(
        "SELECT id, username, password_hash FROM admins WHERE username = ?"
    );
    if (!$stmt) { return null; }
    $stmt->bind_param("s", $username);
    if (!$stmt->execute()) {
        $stmt->close();
        return null;
    }
    $result = $stmt->get_result();
    $account = $result ? $result->fetch_assoc() : null;
    $stmt->close();
    if ($account && password_verify($password, $account["password_hash"])) {
        return $account;
    }
    return null;
}
