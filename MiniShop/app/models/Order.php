<?php
class Order {
    // Returns the new order id, or null if the cart is empty / has unavailable items
    public function createFromCart(int $cartId, int $userId): ?int {
        $db = db();
        $db->beginTransaction();
        try {
            $st = $db->prepare("SELECT p.id, p.seller_id, p.name, p.price, p.is_active, ci.quantity
                FROM cart_items ci JOIN products p ON p.id = ci.product_id WHERE ci.cart_id = ? FOR UPDATE");
            $st->execute([$cartId]);
            $items = $st->fetchAll();
            if (!$items || in_array(0, array_map('intval', array_column($items, 'is_active')), true)) {
                $db->rollBack();
                return null;
            }
            $total = 0;
            foreach ($items as $i) $total += $i['price'] * $i['quantity'];
            $st = $db->prepare("INSERT INTO orders (user_id, total, shipping_address, phone)
                SELECT id, ?, address, phone FROM users WHERE id = ?");
            $st->execute([round($total, 2), $userId]);
            if ($st->rowCount() !== 1) throw new RuntimeException('Customer not found');
            $orderId = (int) $db->lastInsertId();
            $add = $db->prepare("INSERT INTO order_items (order_id, product_id, seller_id, product_name, unit_price, quantity)
                VALUES (?,?,?,?,?,?)");
            foreach ($items as $i)
                $add->execute([$orderId, $i['id'], $i['seller_id'], $i['name'], $i['price'], $i['quantity']]);
            $db->prepare("DELETE FROM cart_items WHERE cart_id = ?")->execute([$cartId]);
            $db->commit();
            return $orderId;
        } catch (Throwable $e) {
            if ($db->inTransaction()) $db->rollBack();
            throw $e;
        }
    }
}
