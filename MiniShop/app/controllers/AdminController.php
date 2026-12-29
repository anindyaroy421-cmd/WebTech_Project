<?php
class AdminController extends Controller {
    public function page(): void {
        $csrf = $_SESSION['csrf'];
        $isAdmin = !empty($_SESSION['admin']);
        $subscribers = $products = [];
        if ($isAdmin) {
            $model = new Admin();
            $subscribers = $model->subscribers();
            $products = $model->products();
        }
        require ROOT . '/app/views/admin.php';
    }
    public function login(): void {
        $username = $this->input('username');
        if (!(new Admin())->verify($username, $this->input('password', false))) self::json(false, 'Wrong username or password.', [], 401);
        setcookie('RememberedAdmin', $this->input('remember') ? $username : '',
            ['expires' => time() + ($this->input('remember') ? 604800 : -3600), 'httponly' => true, 'samesite' => 'Lax']);
        session_regenerate_id(true);
        $_SESSION['admin'] = true;
        self::json(true, 'OK');
    }
    public function logout(): void {
        unset($_SESSION['admin']);
        self::json(true, 'OK');
    }
    public function discount(): void {
        if (empty($_SESSION['admin'])) self::json(false, 'Admin login required.', [], 401);
        $id = filter_var($this->input('id'), FILTER_VALIDATE_INT);
        $discount = filter_var($this->input('discount'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 90]]);
        if ($id === false || $discount === false) self::json(false, 'Discount must be 0-90.', [], 422);
        (new Admin())->setDiscount($id, $discount);
        self::json(true, 'Saved.');
    }
}
