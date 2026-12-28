<?php
mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli("localhost", "root", "");
if ($conn->connect_error) {
    http_response_code(500);
    die("Database connection failed. Start MySQL in XAMPP and reload.");
}
$conn->set_charset("utf8mb4");

// First run: create the database, tables and demo admin from database.sql.
if (!$conn->select_db("delivery_portal")
    || $conn->query("SHOW TABLES LIKE 'admins'")->num_rows === 0) {
    if (!$conn->multi_query(file_get_contents(__DIR__ . "/../database.sql"))) {
        die("Database setup failed: " . $conn->error);
    }
    while ($conn->more_results() && $conn->next_result()) { }
    if ($conn->error) { die("Database setup failed: " . $conn->error); }
    $conn->select_db("delivery_portal");
}

// Add anything an older database is missing, so no manual setup step is needed.
$column = $conn->query("SHOW COLUMNS FROM delivery_partners LIKE 'status'");
if ($column && $column->num_rows === 0) {
    $conn->query("ALTER TABLE delivery_partners
        ADD COLUMN status VARCHAR(20) NOT NULL DEFAULT 'Active'");
    $conn->query("UPDATE delivery_partners SET vehicle = 'Cycle' WHERE vehicle = 'Bicycle'");
}
$conn->query("CREATE TABLE IF NOT EXISTS deliveries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    partner_id INT NOT NULL,
    customer_name VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(11) NOT NULL,
    pickup VARCHAR(255) NOT NULL,
    dropoff VARCHAR(255) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
$column = $conn->query("SHOW COLUMNS FROM deliveries LIKE 'cancelled_by'");
if ($column && $column->num_rows === 0) {
    $conn->query("ALTER TABLE deliveries ADD COLUMN cancelled_by VARCHAR(20) NULL");
}
