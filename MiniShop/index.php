<?php
// Front Controller: every request comes here
session_name("MiniShopSession");
session_set_cookie_params(["httponly" => true, "samesite" => "Lax"]);
session_start();
foreach (["config/Database", "models/Seller", "models/Authentication",
          "controllers/SellerController", "controllers/AuthController"] as $file) {
    require_once __DIR__ . "/$file.php";
}

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }
function input($key) { return is_string($_POST[$key] ?? null) ? $_POST[$key] : ""; }
function go($action) { header("Location: index.php?action=$action"); exit; }
function requireLogin() { if (!isset($_SESSION["LoggedInUsername"])) go("admin"); header("Cache-Control: no-store"); }
// Admin can edit any shop; a seller only their own
function requireOwner($id) {
    if (!isset($_SESSION["LoggedInUsername"]) && (int)($_SESSION["SellerId"] ?? 0) !== $id) go("login");
    header("Cache-Control: no-store");
}
function hasDigit($t) { return preg_match('/[0-9]/', $t) === 1; }
function hasRepeat($t, $times) { return preg_match('/(.)\1{' . ($times - 1) . '}/su', $t) === 1; }
function csrf() {
    $_SESSION["Token"] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="token" value="' . $_SESSION["Token"] . '">';
}

$post = $_SERVER["REQUEST_METHOD"] === "POST";
if ($post && (empty($_SESSION["Token"]) || !hash_equals($_SESSION["Token"], input("token")))) {
    http_response_code(403);
    die("Form expired. Go back, reload and try again.");
}

$model = new Seller((new Database())->getConnection());
$seller = new SellerController($model);
$auth = new AuthController($model);
$action = $_GET["action"] ?? "index";
$id = max(0, (int)($_REQUEST["id"] ?? 0));

if (in_array($action, ["add", "check", "update", "delete", "logout"], true) && !$post) go("index");

switch ($action) {
    case "index":   $seller->form(); break;
    case "add":     $seller->save(); break;
    case "sellers": $seller->index(); break;
    case "edit":    $id ? $seller->form($id) : go("sellers"); break;
    case "update":  $id ? $seller->save($id) : go("sellers"); break;
    case "delete":  $seller->delete($id); break;
    case "check":   $seller->check($id); break;
    case "account": $seller->account(); break;
    case "login":   $auth->login(); break;
    case "admin":   $auth->login(true); break;
    case "logout":  $auth->logout(); break;
    case "soon":    require __DIR__ . "/views/soon.php"; break;
    default:        http_response_code(404); echo "Page not found";
}
