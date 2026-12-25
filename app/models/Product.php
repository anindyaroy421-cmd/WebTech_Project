<?php
class Product {
    private const SELECT = "SELECT p.id, p.name, c.name AS category, p.price, p.discount, p.icon, p.image,
        p.description AS `desc` FROM products p JOIN categories c ON c.id = p.category_id WHERE p.is_active = 1";

    public function search(string $text, string $category, string $sort): array {
        $sql = self::SELECT;
        $args = [];
        if ($text !== '') { $sql .= " AND p.name LIKE ?"; $args[] = '%' . addcslashes($text, '%_\\') . '%'; }
        if ($category !== '' && $category !== 'All') { $sql .= " AND c.name = ?"; $args[] = $category; }
        $sql .= " ORDER BY " . (['low' => 'p.price ASC', 'high' => 'p.price DESC'][$sort] ?? 'p.id');
        $st = db()->prepare($sql);
        $st->execute($args);
        return array_map(fn($p) => ['id' => (int) $p['id'], 'price' => (float) $p['price'],
            'discount' => (int) $p['discount']] + $p, $st->fetchAll());
    }
    public function find(int $id): ?array {
        $st = db()->prepare(self::SELECT . " AND p.id = ?");
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }
}
