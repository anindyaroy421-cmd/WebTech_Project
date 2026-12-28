<?php
class Seller {
    private $conn;
    public function __construct($conn) { $this->conn = $conn; }

    // Prepare -> Bind -> Execute
    private function run($sql, $types, $values) {
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($types, ...$values);
        $stmt->execute();
        return $stmt;
    }
    public function insert($d, $hash) {
        $this->run("INSERT INTO sellers (shop,owner,email,phone,city,website,category,about,password)
                    VALUES (?,?,?,?,?,?,?,?,?)", "sssssssss", [...array_values($d), $hash]);
    }
    public function getAll() {
        return $this->conn->query("SELECT * FROM sellers ORDER BY id");
    }
    public function getById($id) {
        return $this->run("SELECT * FROM sellers WHERE id=?", "i", [$id])->get_result()->fetch_assoc();
    }
    public function update($id, $d) {
        $this->run("UPDATE sellers SET shop=?,owner=?,email=?,phone=?,city=?,website=?,category=?,about=?
                    WHERE id=?", "ssssssssi", [...array_values($d), $id]);
    }
    public function setPassword($id, $hash) {
        $this->run("UPDATE sellers SET password=? WHERE id=?", "si", [$hash, $id]);
    }
    public function getByEmail($email) {
        return $this->run("SELECT * FROM sellers WHERE email=?", "s", [$email])->get_result()->fetch_assoc();
    }
    public function delete($id) {
        $this->run("DELETE FROM sellers WHERE id=?", "i", [$id]);
    }
    // Business rule: one email = one shop
    public function emailExists($email, $ignoreId) {
        return $this->run("SELECT id FROM sellers WHERE email=? AND id<>?", "si", [$email, $ignoreId])
                    ->get_result()->num_rows > 0;
    }
}
