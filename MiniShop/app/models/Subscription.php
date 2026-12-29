<?php
class Subscription {
    private function run(string $sql, array $args): PDOStatement {
        $st = db()->prepare($sql);
        $st->execute($args);
        return $st;
    }
    public function emailOf(int $userId): ?string {
        return $this->run("SELECT email FROM users WHERE id = ?", [$userId])->fetchColumn() ?: null;
    }
    public function find(string $email): ?array {
        return $this->run("SELECT preference, created_at FROM newsletter_subscribers WHERE email = ?", [$email])->fetch() ?: null;
    }
    // Creates the subscription, or updates the preference if it already exists
    public function save(string $email, string $preference): void {
        $this->run("INSERT INTO newsletter_subscribers (email, preference) VALUES (?,?)
            ON DUPLICATE KEY UPDATE preference = ?", [$email, $preference, $preference]);
    }
    public function cancel(string $email): void {
        $this->run("DELETE FROM newsletter_subscribers WHERE email = ?", [$email]);
    }
}
