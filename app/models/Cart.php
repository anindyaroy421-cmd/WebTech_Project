<?php
class Cart {
    private function run(string $sql, array $args): PDOStatement {
        $st = db()->prepare($sql);
        $st->execute($args);
        return $st;
    }
    public function create(?int $userId): int {
        $this->run("INSERT INTO carts (user_id) VALUES (?)", [$userId]);
        return (int) db()->lastInsertId();
    }
    public function exists(int $cartId): bool {
        return (bool) $this->run("SELECT 1 FROM carts WHERE id = ?", [$cartId])->fetchColumn();
    }
    // Returns the one cart this customer should use after login or registration.
    public function restoreForUser(int $guestCartId, int $userId): int {
        $db = db();
        $db->beginTransaction();
        try {
            // Lock the customer row so two logins at once cannot create two carts
            $this->run("SELECT id FROM users WHERE id = ? FOR UPDATE", [$userId]);
            $owned = $this->run("SELECT id FROM carts WHERE user_id = ? ORDER BY id DESC FOR UPDATE", [$userId])
                ->fetchAll(PDO::FETCH_COLUMN);
            // The session cart is used only if nobody owns it (a guest cart)
            $guest = $this->run("SELECT id FROM carts WHERE id = ? AND user_id IS NULL FOR UPDATE", [$guestCartId])
                ->fetchColumn();

            if ($owned) {
                $cartId = (int) array_shift($owned);
                if ($guest) $owned[] = $guest;
                foreach ($owned as $otherId) $this->merge((int) $otherId, $cartId);
            } elseif ($guest) {
                $cartId = (int) $guest;
                $this->run("UPDATE carts SET user_id = ? WHERE id = ?", [$userId, $cartId]);
            } else {
                $cartId = $this->create($userId);
            }
            $db->commit();
            return $cartId;
        } catch (Throwable $e) {
            if ($db->inTransaction()) $db->rollBack();
            throw $e;
        }
    }
    // Moves items into $toId (same product: keeps the larger quantity), then deletes $fromId
    private function merge(int $fromId, int $toId): void {
        $rows = $this->run("SELECT product_id, quantity FROM cart_items WHERE cart_id = ?", [$fromId])->fetchAll();
        foreach ($rows as $r) {
            $this->run("INSERT INTO cart_items (cart_id, product_id, quantity) VALUES (?,?,?)
                ON DUPLICATE KEY UPDATE quantity = GREATEST(quantity, ?)",
                [$toId, $r['product_id'], $r['quantity'], $r['quantity']]);
        }
        $this->run("DELETE FROM carts WHERE id = ?", [$fromId]);
    }
    public function add(int $cartId, int $productId): void {
        $this->run("INSERT INTO cart_items (cart_id, product_id, quantity) VALUES (?,?,1)
            ON DUPLICATE KEY UPDATE quantity = LEAST(quantity + 1, 99)", [$cartId, $productId]);
    }
    public function change(int $cartId, int $productId, int $change): void {
        $this->run("UPDATE cart_items SET quantity = LEAST(quantity + ?, 99) WHERE cart_id = ? AND product_id = ?",
            [$change, $cartId, $productId]);
        $this->run("DELETE FROM cart_items WHERE cart_id = ? AND quantity < 1", [$cartId]);
    }
    public function remove(int $cartId, int $productId): void {
        $this->run("DELETE FROM cart_items WHERE cart_id = ? AND product_id = ?", [$cartId, $productId]);
    }
    public function clear(int $cartId): void {
        $this->run("DELETE FROM cart_items WHERE cart_id = ?", [$cartId]);
    }
    public function summary(int $cartId): array {
        $this->run("DELETE ci FROM cart_items ci JOIN products p ON p.id = ci.product_id
            WHERE ci.cart_id = ? AND p.is_active = 0", [$cartId]);
        $rows = $this->run("SELECT p.id, p.name, p.price, p.icon, p.image, ci.quantity AS qty
            FROM cart_items ci JOIN products p ON p.id = ci.product_id
            WHERE ci.cart_id = ? AND p.is_active = 1 ORDER BY p.id", [$cartId])->fetchAll();
        $items = []; $count = 0; $total = 0;
        foreach ($rows as $r) {
            $line = round($r['price'] * $r['qty'], 2);
            $items[] = ['id' => (int) $r['id'], 'price' => (float) $r['price'], 'qty' => (int) $r['qty'], 'lineTotal' => $line] + $r;
            $count += $r['qty']; $total += $line;
        }
        return ['items' => $items, 'count' => $count, 'subtotal' => round($total, 2), 'total' => round($total, 2)];
    }
}
