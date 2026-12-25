<?php
function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;
    $c = ['host' => 'localhost', 'name' => 'minishop_db', 'user' => 'root', 'pass' => ''];
    // Optional private override (not committed to Git)
    if (is_file(__DIR__ . '/database.local.php')) $c = array_merge($c, require __DIR__ . '/database.local.php');
    return $pdo = new PDO("mysql:host={$c['host']};dbname={$c['name']};charset=utf8mb4", $c['user'], $c['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}
