<?php
class ProductController extends Controller {
    public function index(): void {
        $get = fn($k) => is_string($_GET[$k] ?? null) ? trim($_GET[$k]) : '';
        $products = (new Product())->search($get('search'), $get('category'), $get('sort'));
        self::json(true, 'OK', ['products' => $products]);
    }
}
