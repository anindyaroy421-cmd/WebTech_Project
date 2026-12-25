<?php
class Subscriber {
    // false = email already subscribed
    public function add(string $email): bool {
        $st = db()->prepare("INSERT IGNORE INTO newsletter_subscribers (email) VALUES (?)");
        $st->execute([$email]);
        return $st->rowCount() === 1;
    }
}
