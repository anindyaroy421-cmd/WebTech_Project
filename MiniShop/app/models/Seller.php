<?php
class Seller extends Model {
    private const FIELDS = ['shop','owner','email','phone','city','website','category','about'];

    public function insert(array $d, string $hash): void {
        $this->run("INSERT INTO sellers (" . implode(',', self::FIELDS) . ",password_hash) VALUES (?,?,?,?,?,?,?,?,?)",
            [...array_values($d), $hash]);
    }
    public function update(int $id, array $d): void {
        $this->run("UPDATE sellers SET " . implode('=?,', self::FIELDS) . "=? WHERE id=?", [...array_values($d), $id]);
    }
    public function setPassword(int $id, string $hash): void { $this->run("UPDATE sellers SET password_hash=? WHERE id=?", [$hash, $id]); }
    public function all(): array { return $this->run("SELECT * FROM sellers ORDER BY id")->fetchAll(); }
    public function find(int $id): ?array { return $this->run("SELECT * FROM sellers WHERE id=?", [$id])->fetch() ?: null; }
    public function findByEmail(string $email): ?array { return $this->run("SELECT * FROM sellers WHERE email=?", [$email])->fetch() ?: null; }
    public function delete(int $id): void { $this->run("DELETE FROM sellers WHERE id=?", [$id]); }
    // Business rule: one email = one shop
    public function emailExists(string $email, int $ignoreId): bool {
        return (bool) $this->run("SELECT 1 FROM sellers WHERE email=? AND id<>?", [$email, $ignoreId])->fetchColumn();
    }
}
