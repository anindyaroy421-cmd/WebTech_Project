<?php
class SellerController {
    private $model;
    const CATEGORIES = ["Fashion", "Electronics", "Books", "Home"];
    public function __construct($model) { $this->model = $model; }

    // Add form (id = 0) or edit form
    public function form($id = 0) {
        $seller = [];
        if ($id > 0) {
            requireOwner($id);
            $seller = $this->model->getById($id) ?: die("Seller not found");
        }
        $errors = $_SESSION["Errors"] ?? [];
        $old = $_SESSION["Old"] ?? $seller;
        $msg = $_SESSION["Msg"] ?? "";
        unset($_SESSION["Errors"], $_SESSION["Old"], $_SESSION["Msg"]);
        require __DIR__ . "/../views/register.php";
    }

    public function index() {
        requireLogin();
        $_SESSION["PageVisits"] = ($_SESSION["PageVisits"] ?? 0) + 1;
        $sellers = $this->model->getAll();
        require __DIR__ . "/../views/sellers.php";
    }

    public function save($id = 0) {
        if ($id > 0) {
            requireOwner($id);
            if (!$this->model->getById($id)) die("Seller not found");
        }
        [$d, $errors] = $this->validate($id);
        if ($errors) {   // keep typed values, then Post/Redirect/Get
            $_SESSION["Errors"] = $errors;
            $_SESSION["Old"] = $d + ["id" => $id, "terms" => isset($_POST["terms"])];
            go($id ? "edit&id=$id" : "index");
        }
        if ($id) {
            $this->model->update($id, $d);
            if (input("password") !== "") $this->model->setPassword($id, password_hash(input("password"), PASSWORD_DEFAULT));
            go(isset($_SESSION["LoggedInUsername"]) ? "sellers" : "account");
        }
        $this->model->insert($d, password_hash(input("password"), PASSWORD_DEFAULT));
        $first = explode(" ", $d["owner"])[0];
        $_SESSION["Msg"] = "Thank you, $first! {$d['shop']} is registered.";
        go("index");
    }

    // Live check while typing: same rules, nothing is saved
    public function check($id) {
        if ($id > 0) requireOwner($id);
        header("Content-Type: application/json");
        echo json_encode($this->validate($id)[1]);
    }

    // A seller sees only their own shop
    public function account() {
        $s = $this->model->getById($_SESSION["SellerId"] ?? 0);
        if (!$s) go("login");
        header("Cache-Control: no-store");
        require __DIR__ . "/../views/account.php";
    }

    public function delete($id) {
        requireLogin();
        if ($id > 0) $this->model->delete($id);
        go("sellers");
    }

    // Same rules as the old script.js, now on the server
    private function validate($id) {
        $d = [];
        foreach (["shop","owner","email","phone","city","website","category","about"] as $f) {
            $d[$f] = trim(input($f));
        }
        $d["about"] = str_replace("\r\n", "\n", $d["about"]);
        extract($d);
        $er = [];
        $len = fn($t) => mb_strlen($t);

        if ($shop === "") $er["shop"] = "Please enter your shop name.";
        elseif ($len($shop) < 3) $er["shop"] = "Shop name must have at least 3 characters.";
        elseif ($len($shop) > 40) $er["shop"] = "Shop name must be 40 characters or less.";

        if ($owner === "") $er["owner"] = "Please enter the owner name.";
        elseif (hasDigit($owner)) $er["owner"] = "Owner name cannot have numbers.";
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
        elseif (hasRepeat($phone, 7)) $er["phone"] = "This phone number looks fake. Please check it.";

        if ($city === "") $er["city"] = "Please enter your city.";
        elseif ($len($city) < 2) $er["city"] = "City name is too short.";
        elseif (hasDigit($city)) $er["city"] = "City name cannot have numbers.";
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
        elseif (hasRepeat($about, 5)) $er["about"] = "Please do not repeat the same character again and again.";
        elseif ($len($about) > 300) $er["about"] = "Keep it under 300 characters. Remove " . ($len($about) - 300) . " characters.";

        $pass = input("password");   // required for new shops, blank on edit = keep old
        if (!$id || $pass !== "") {
            if ($pass === "") $er["password"] = "Please enter a password.";
            elseif (strlen($pass) < 6) $er["password"] = "Password must have at least 6 characters.";
            elseif (strlen($pass) > 72) $er["password"] = "Password is too long.";
            elseif (!preg_match('/[A-Za-z]/', $pass) || !hasDigit($pass)) $er["password"] = "Password needs at least one letter and one number.";
            elseif ($pass !== input("confirm")) $er["confirm"] = "The two passwords do not match.";
        }

        if (!isset($_POST["terms"])) $er["terms"] = "You must agree to the seller terms.";

        return [$d, $er];
    }
}
