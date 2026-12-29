<?php
class AuthController extends Controller {
    public function page(): void {
        require ROOT . '/app/views/register_page.php';
    }
    public function me(): void {
        self::json(true, 'OK', ['user' => $_SESSION['user'] ?? null]);
    }
    public function register(): void {
        $name = $this->input('full_name');
        $email = strtolower($this->input('email'));
        $pass = $this->input('password', false);
        $phone = $this->input('phone');
        $address = $this->input('address');
        $errors = [];
        if ($name === '' || mb_strlen($name) > 100) $errors['fullName'] = 'Enter your full name (max 100 characters).';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) $errors['email'] = 'Enter a valid email address.';
        if (strlen($pass) < 6 || strlen($pass) > 72) $errors['password'] = 'Password must be 6-72 characters.';
        if ($pass !== $this->input('confirm_password', false)) $errors['confirmPassword'] = 'Passwords do not match.';
        if (!preg_match('/^[0-9+\-\s]{7,15}$/', $phone)) $errors['phone'] = 'Enter a valid phone number.';
        if ($address === '' || mb_strlen($address) > 500) $errors['address'] = 'Enter your address (max 500 characters).';
        if ($errors) self::json(false, 'Please fix the errors.', $errors, 422);

        $users = new User();
        if ($users->findByEmail($email)) self::json(false, 'Email already registered.', ['email' => 'Email already registered.'], 409);
        $id = $users->create($name, $email, password_hash($pass, PASSWORD_DEFAULT), $phone, $address);
        $this->startLogin($users->findByEmail($email), 'Registration successful!', 201);
    }
    public function login(): void {
        $user = (new User())->findByEmail(strtolower($this->input('email')));
        if (!$user || !password_verify($this->input('password', false), $user['password_hash']))
            self::json(false, 'Wrong email or password.', [], 401);
        if ($user['role'] !== 'customer') self::json(false, 'This login is for customers only.', [], 403);
        $this->startLogin($user, 'Login successful!');
    }
    public function logout(): void {
        $_SESSION = [];
        session_regenerate_id(true);
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
        self::json(true, 'You are logged out', ['csrf' => $_SESSION['csrf']]);
    }
    private function startLogin(array $u, string $message, int $status = 200): void {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => (int) $u['id'], 'name' => $u['full_name'], 'role' => $u['role']];
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
        $_SESSION['cart_id'] = (new Cart())->restoreForUser((int) ($_SESSION['cart_id'] ?? 0), (int) $u['id']);
        self::json(true, $message, ['user' => $_SESSION['user'], 'csrf' => $_SESSION['csrf']], $status);
    }
}
