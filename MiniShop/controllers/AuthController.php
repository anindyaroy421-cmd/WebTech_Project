<?php
class AuthController {
    private $model;
    public function __construct($model) { $this->model = $model; }

    // $isAdmin = true for the admin page, false for the seller page
    public function login($isAdmin = false) {
        $post = $_SERVER["REQUEST_METHOD"] === "POST";
        if (!$post && $isAdmin && isset($_SESSION["LoggedInUsername"])) go("sellers");
        if (!$post && !$isAdmin && isset($_SESSION["SellerId"])) go("account");

        $cookie = $isAdmin ? "RememberedAdmin" : "RememberedUsername";
        $error = "";
        $username = is_string($_COOKIE[$cookie] ?? null) ? $_COOKIE[$cookie] : "";

        if ($post) {
            $username = trim(input("username"));
            $seller = $isAdmin ? null : $this->model->getByEmail($username);
            $ok = $isAdmin ? authenticate($username, input("password"))
                           : ($seller && password_verify(input("password"), $seller["password"]));
            if ($ok) {
                session_regenerate_id(true);
                unset($_SESSION["LoggedInUsername"], $_SESSION["SellerId"]);
                if ($isAdmin) $_SESSION["LoggedInUsername"] = $username;
                else $_SESSION["SellerId"] = $seller["id"];
                $keep = isset($_POST["remember"]);
                setcookie($cookie, $keep ? $username : "",
                    time() + ($keep ? 86400 * 7 : -3600), "/", "", false, true);
                go($isAdmin ? "sellers" : "account");
            }
            $error = "Wrong email or password.";
        }
        require __DIR__ . "/../views/login.php";
    }

    public function logout() {
        $to = isset($_SESSION["LoggedInUsername"]) ? "admin" : "login";
        session_unset();
        setcookie(session_name(), "", time() - 3600, "/");
        session_destroy();
        go($to);
    }
}
