<?php
function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;
    $c = ['host' => 'localhost', 'name' => 'minishop_db', 'user' => 'root', 'pass' => ''];
    // Optional private override (not committed to Git)
    if (is_file(__DIR__ . '/database.local.php')) $c = array_merge($c, require __DIR__ . '/database.local.php');
    $db = new PDO("mysql:host={$c['host']};charset=utf8mb4", $c['user'], $c['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    setupDatabase($db, $c['name']);
    return $pdo = $db;
}

// First run, or an older database: creates whatever is missing. Existing rows are kept.
function setupDatabase(PDO $db, string $name): void {
    try {
        $db->exec("USE `$name`");
        $tables = $db->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
        $needed = ['admins', 'sellers', 'delivery_partners', 'deliveries', 'users', 'categories', 'products',
            'carts', 'cart_items', 'orders', 'order_items', 'newsletter_subscribers'];
        if (!array_diff($needed, $tables)
            && $db->query("SHOW COLUMNS FROM newsletter_subscribers LIKE 'preference'")->fetch()
            && $db->query("SELECT 1 FROM admins WHERE username = 'ad@gmail.com'")->fetch()) return;
    } catch (PDOException $e) {
        if (($e->errorInfo[1] ?? 0) !== 1049) throw $e; // 1049 = database does not exist yet
    }
    $sql = preg_replace('/^--.*$/m', '', file_get_contents(__DIR__ . '/../database/minishop.sql'));
    foreach (preg_split('/;\s*\n/', $sql) as $statement)
        if (trim($statement) !== '') $db->exec($statement);
}
