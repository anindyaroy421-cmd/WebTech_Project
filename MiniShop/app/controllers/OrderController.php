<?php
class OrderController extends Controller {
    public function checkout(): void {
        $user = $_SESSION['user'] ?? null;
        if (!$user) self::json(false, 'Please login / register first to buy', [], 401);
        if ($user['role'] !== 'customer') self::json(false, 'Only customers can buy.', [], 403);
        $orderId = (new Order())->createFromCart($_SESSION['cart_id'] ?? 0, $user['id']);
        if (!$orderId) self::json(false, 'Your cart is empty or an item is unavailable.', [], 422);
        self::json(true, "Order #$orderId placed! Thank you, {$user['name']}", ['order_id' => $orderId], 201);
    }
}
