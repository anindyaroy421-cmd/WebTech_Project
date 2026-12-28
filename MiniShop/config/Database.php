<?php
class Database {
    private $conn;
    public function __construct() {
        try {
            $this->conn = new mysqli("localhost", "root", "");
            $this->conn->set_charset("utf8mb4");
            // Create the database and table on first run
            $this->conn->query("CREATE DATABASE IF NOT EXISTS minishop CHARACTER SET utf8mb4");
            $this->conn->select_db("minishop");
            $this->conn->query("CREATE TABLE IF NOT EXISTS sellers (
                id INT AUTO_INCREMENT PRIMARY KEY,
                shop VARCHAR(40) NOT NULL,
                owner VARCHAR(100) NOT NULL,
                email VARCHAR(100) NOT NULL UNIQUE,
                phone CHAR(11) NOT NULL,
                city VARCHAR(50) NOT NULL,
                website VARCHAR(255) NOT NULL DEFAULT '',
                category VARCHAR(20) NOT NULL,
                about VARCHAR(300) NOT NULL,
                password VARCHAR(255) NOT NULL DEFAULT ''
            )");
            // Add the column to a table made by the older version
            if ($this->conn->query("SHOW COLUMNS FROM sellers LIKE 'password'")->num_rows === 0) {
                $this->conn->query("ALTER TABLE sellers ADD password VARCHAR(255) NOT NULL DEFAULT ''");
            }
        } catch (mysqli_sql_exception $e) {
            die("Database error: " . htmlspecialchars($e->getMessage()));
        }
    }
    public function getConnection() { return $this->conn; }
}
