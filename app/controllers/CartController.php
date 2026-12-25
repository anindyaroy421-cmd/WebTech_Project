<?php
class CartController extends Controller {
    private Cart $cart;
    public function __construct() { $this->cart = new Cart(); }

    public function show(): void { $this->respond('OK'); }

    public function add(): void {
        $product = (new Product())->find($this->productId());
        if (!$product) self::json(false, 'Product not found.', [], 404);
        if (empty($_SESSION['cart_id']) || !$this->cart->exists($_SESSION['cart_id']))
            $_SESSION['cart_id'] = $this->cart->create($_SESSION['user']['id'] ?? null);
        $this->cart->add($_SESSION['cart_id'], (int) $product['id']);
        $this->respond($product['name'] . ' added to cart');
    }
    public function update(): void {
        $change = (int) $this->input('change');
        if (!in_array($change, [1, -1], true)) self::json(false, 'Invalid quantity change.', [], 422);
        $id = $this->productId();
        if (isset($_SESSION['cart_id'])) $this->cart->change($_SESSION['cart_id'], $id, $change);
        $this->respond('Cart updated');
    }
    public function remove(): void {
        $id = $this->productId();
        if (isset($_SESSION['cart_id'])) $this->cart->remove($_SESSION['cart_id'], $id);
        $this->respond('Item removed');
    }
    public function clear(): void {
        if (isset($_SESSION['cart_id'])) $this->cart->clear($_SESSION['cart_id']);
        $this->respond('Cart cleared');
    }
    private function productId(): int {
        $id = filter_var($this->input('id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$id) self::json(false, 'Invalid product.', [], 422);
        return $id;
    }
    private function respond(string $message): void {
        self::json(true, $message, $this->cart->summary($_SESSION['cart_id'] ?? 0));
    }
}
