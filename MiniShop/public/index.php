<?php
ini_set('display_errors', '0');
ini_set('log_errors', '1');
session_name('MiniShopSession');
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true,
    'cookie_secure' => !empty($_SERVER['HTTPS'])]);
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
define('ROOT', dirname(__DIR__));
require ROOT . '/config/database.php';
require ROOT . '/app/core/helpers.php';
spl_autoload_register(function ($class) {
    foreach (['core', 'controllers', 'models'] as $dir) {
        $file = ROOT . "/app/$dir/$class.php";
        if (is_file($file)) { require $file; return; }
    }
});
set_exception_handler(function (Throwable $e) {
    error_log($e);
    // The exact cause is shown only on your own computer
    $local = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);
    Controller::json(false, 'Something went wrong. ' . ($local ? $e->getMessage() : 'Please try again.'), [], 500);
});
$routes = require ROOT . '/routes/web.php';
$path = is_string($_GET['r'] ?? '') ? trim($_GET['r'] ?? '', '/') : '?';
if (!isset($routes[$path])) Controller::json(false, 'Not found', [], 404);
[$method, $class, $action] = $routes[$path];
$verb = $_SERVER['REQUEST_METHOD'];
if (!in_array($verb, explode('|', $method), true)) {
    header('Allow: ' . str_replace('|', ', ', $method));
    Controller::json(false, 'Method not allowed', [], 405);
}
$controller = new $class();
if ($verb === 'POST') $controller->checkCsrf();
$controller->$action();
