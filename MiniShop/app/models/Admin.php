<?php
class Admin {
    public function subscribers(): array {
        return db()->query("SELECT email, preference, created_at FROM newsletter_subscribers ORDER BY created_at DESC")->fetchAll();
    }
    public function products(): array {
        return db()->query("SELECT id, name, price, discount FROM products ORDER BY id")->fetchAll();
    }
    // price holds the discounted price, so it is recalculated before discount changes
    public function setDiscount(int $id, int $discount): void {
        db()->prepare("UPDATE products SET price = ROUND(price * (100 - ?) / (100 - discount), 2), discount = ? WHERE id = ?")
            ->execute([$discount, $discount, $id]);
    }
    public function verify(string $username, string $password): bool {
        $st = db()->prepare("SELECT password_hash FROM admins WHERE username = ?");
        $st->execute([$username]);
        $hash = $st->fetchColumn();
        return $hash && password_verify($password, $hash);
    }
}
