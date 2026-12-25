<?php
class User {
    public function findByEmail(string $email): ?array {
        $st = db()->prepare("SELECT * FROM users WHERE email = ?");
        $st->execute([$email]);
        return $st->fetch() ?: null;
    }
    public function create(string $name, string $email, string $hash, string $phone, string $address): int {
        db()->prepare("INSERT INTO users (full_name, email, password_hash, phone, address, role) VALUES (?,?,?,?,?,'customer')")
            ->execute([$name, $email, $hash, $phone, $address]);
        return (int) db()->lastInsertId();
    }
}
