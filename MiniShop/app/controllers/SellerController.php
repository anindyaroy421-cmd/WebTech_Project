<?php
class SellerController extends Controller {
    private Seller $model;
    const CATEGORIES = ["Fashion", "Electronics", "Books", "Home"];
    public function __construct() { $this->model = new Seller(); }

    // Add form (id = 0) or edit form
    public function register(): void { $this->form(0); }
    public function edit(): void {
        $id = $this->id();
        if (!$id) go('seller/account');
        $this->form($id);
    }
    private function form(int $id): void {
        $seller = [];
        if ($id) {
            $this->requireOwner($id);
            $seller = $this->model->find($id) ?? $this->notFound();
        }
        $errors = $_SESSION['seller_errors'] ?? [];
        $old = $_SESSION['seller_old'] ?? $seller;
        $msg = $_SESSION['seller_msg'] ?? '';
        unset($_SESSION['seller_errors'], $_SESSION['seller_old'], $_SESSION['seller_msg']);
        $this->view('seller/register', compact('id', 'errors', 'old', 'msg'));
    }

    public function save(): void {
        $id = $this->id();
        if ($id) {
            $this->requireOwner($id);
            if (!$this->model->find($id)) $this->notFound();
        }
        [$d, $errors] = $this->validate($id);
        if ($errors) {   // keep typed values, then Post/Redirect/Get
            $_SESSION['seller_errors'] = $errors;
            $_SESSION['seller_old'] = $d + ['id' => $id, 'terms' => isset($_POST['terms'])];
            go($id ? "seller/edit&id=$id" : 'seller');
        }
        $pass = $this->input('password', false);
        if ($id) {
            $this->model->update($id, $d);
            if ($pass !== '') $this->model->setPassword($id, password_hash($pass, PASSWORD_DEFAULT));
            go(!empty($_SESSION['admin']) ? 'admin/sellers' : 'seller/account');
        }
        $this->model->insert($d, password_hash($pass, PASSWORD_DEFAULT));
        $first = explode(' ', $d['owner'])[0];
        $_SESSION['seller_msg'] = "Thank you, $first! {$d['shop']} is registered.";
        go('seller');
    }

    // Live check while typing: same rules, nothing is saved
    public function check(): void {
        $id = $this->id();
        if ($id) $this->requireOwner($id);
        self::json(true, 'OK', ['errors' => (object) $this->validate($id)[1]]);
    }

    public function login(): void {
        if (!empty($_SESSION['seller_id'])) go('seller/account');
        $error = '';
        $username = is_string($_COOKIE['RememberedSeller'] ?? null) ? $_COOKIE['RememberedSeller'] : '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $this->input('username');
            $seller = $this->model->findByEmail($username);
            if ($seller && password_verify($this->input('password', false), $seller['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['seller_id'] = (int) $seller['id'];
                $keep = isset($_POST['remember']);
                setcookie('RememberedSeller', $keep ? $username : '',
                    ['expires' => time() + ($keep ? 604800 : -3600), 'httponly' => true, 'samesite' => 'Lax']);
                go('seller/account');
            }
            $error = 'Wrong email or password.';
        }
        $this->view('seller/login', compact('error', 'username'));
    }
    public function logout(): void {
        unset($_SESSION['seller_id']);
        session_regenerate_id(true);
        go('seller/login');
    }

    // A seller sees only their own shop
    public function account(): void {
        $s = $this->model->find((int) ($_SESSION['seller_id'] ?? 0));
        if (!$s) {
            unset($_SESSION['seller_id']); // deleted shop: avoids a redirect loop
            go('seller/login');
        }
        header('Cache-Control: no-store');
        $this->view('seller/account', compact('s'));
    }

    public function index(): void {
        requireAdmin();
        $_SESSION['page_visits'] = ($_SESSION['page_visits'] ?? 0) + 1;
        $this->view('seller/sellers', ['sellers' => $this->model->all()]);
    }
    public function delete(): void {
        requireAdmin();
        $this->model->delete($this->id());
        go('admin/sellers');
    }

    private function id(): int { return max(0, (int) (is_string($_REQUEST['id'] ?? null) ? $_REQUEST['id'] : 0)); }
    private function notFound(): void { http_response_code(404); exit('Seller not found'); }
    // Admin can edit any shop; a seller only their own
    private function requireOwner(int $id): void {
        if (empty($_SESSION['admin']) && ($_SESSION['seller_id'] ?? 0) !== $id) go('seller/login');
        header('Cache-Control: no-store');
    }

    // Same rules as the old script.js, now on the server
    private function validate($id) {
        $d = [];
        foreach (["shop","owner","email","phone","city","website","category","about"] as $f) {
            $d[$f] = $this->input($f);
        }
        $d["about"] = str_replace("\r\n", "\n", $d["about"]);
        extract($d);
        $er = [];
        $len = fn($t) => mb_strlen($t);

        if ($shop === "") $er["shop"] = "Please enter your shop name.";
        elseif ($len($shop) < 3) $er["shop"] = "Shop name must have at least 3 characters.";
        elseif ($len($shop) > 40) $er["shop"] = "Shop name must be 40 characters or less.";

        if ($owner === "") $er["owner"] = "Please enter the owner name.";
        elseif ($this->hasDigit($owner)) $er["owner"] = "Owner name cannot have numbers.";
        elseif (!str_contains($owner, " ")) $er["owner"] = "Please enter first name and last name.";
        elseif ($len($owner) > 100) $er["owner"] = "Owner name is too long.";

        $at = strpos($email, "@");
        if ($email === "") $er["email"] = "Please enter your email.";
        elseif (str_contains($email, " ")) $er["email"] = "Email cannot have spaces.";
        elseif ($at === false) $er["email"] = "Email must have '@'.";
        elseif ($at === 0) $er["email"] = "Write something before '@'.";
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || !str_contains(substr($email, $at), "."))
            $er["email"] = "Email needs a dot after '@', like name@example.com.";
        elseif ($len($email) > 100) $er["email"] = "Email is too long.";
        elseif ($this->model->emailExists($email, $id)) $er["email"] = "This email is already registered.";

        $n = strlen($phone);
        if ($phone === "") $er["phone"] = "Please enter your phone number.";
        elseif (str_contains($phone, " ")) $er["phone"] = "Phone number cannot have spaces.";
        elseif (!ctype_digit($phone)) $er["phone"] = "Phone number can have only numbers (no +, - or letters).";
        elseif ($n < 11) $er["phone"] = "Phone number is missing " . (11 - $n) . " digit(s). It must be 11 digits.";
        elseif ($n > 11) $er["phone"] = "Phone number has " . ($n - 11) . " extra digit(s). It must be 11 digits.";
        elseif (!str_starts_with($phone, "01")) $er["phone"] = "Phone number must start with 01.";
        elseif ($phone[2] < "3") $er["phone"] = "The third digit must be 3 to 9 (013 to 019).";
        elseif ($this->hasRepeat($phone, 7)) $er["phone"] = "This phone number looks fake. Please check it.";

        if ($city === "") $er["city"] = "Please enter your city.";
        elseif ($len($city) < 2) $er["city"] = "City name is too short.";
        elseif ($this->hasDigit($city)) $er["city"] = "City name cannot have numbers.";
        elseif ($len($city) > 50) $er["city"] = "City name is too long.";

        if ($website !== "") {   // optional, as the label says
            if (str_contains($website, " ")) $er["website"] = "Website cannot have spaces.";
            elseif (!preg_match('#^https?://#', $website)) $er["website"] = "Website must start with http:// or https://";
            elseif (!str_contains($website, ".")) $er["website"] = "Website needs a dot, like https://myshop.com";
            elseif ($len($website) > 255) $er["website"] = "Website is too long.";
        }

        if (!in_array($category, self::CATEGORIES, true)) $er["category"] = "Please choose a category.";

        $words = count(preg_split('/\s+/', $about, -1, PREG_SPLIT_NO_EMPTY));
        if ($about === "") $er["about"] = "Please tell us about your shop.";
        elseif ($len($about) < 20) $er["about"] = "Write at least 20 characters. You need " . (20 - $len($about)) . " more.";
        elseif ($words < 4) $er["about"] = "Write at least 4 words. Add " . (4 - $words) . " more.";
        elseif (ctype_digit(preg_replace('/\s+/', '', $about))) $er["about"] = "Write about your shop in words, not only numbers.";
        elseif ($this->hasRepeat($about, 5)) $er["about"] = "Please do not repeat the same character again and again.";
        elseif ($len($about) > 300) $er["about"] = "Keep it under 300 characters. Remove " . ($len($about) - 300) . " characters.";

        $pass = $this->input("password", false);   // required for new shops, blank on edit = keep old
        if (!$id || $pass !== "") {
            if ($pass === "") $er["password"] = "Please enter a password.";
            elseif (strlen($pass) < 6) $er["password"] = "Password must have at least 6 characters.";
            elseif (strlen($pass) > 72) $er["password"] = "Password is too long.";
            elseif (!preg_match('/[A-Za-z]/', $pass) || !$this->hasDigit($pass)) $er["password"] = "Password needs at least one letter and one number.";
            elseif ($pass !== $this->input("confirm", false)) $er["confirm"] = "The two passwords do not match.";
        }

        if (!isset($_POST["terms"])) $er["terms"] = "You must agree to the seller terms.";

        return [$d, $er];
    }

    private function hasDigit(string $t): bool { return preg_match('/[0-9]/', $t) === 1; }
    private function hasRepeat(string $t, int $times): bool { return preg_match('/(.)\1{' . ($times - 1) . '}/su', $t) === 1; }
}
