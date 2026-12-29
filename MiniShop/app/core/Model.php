<?php
class Model {
    protected function run(string $sql, array $args = []): PDOStatement {
        $st = db()->prepare($sql);
        $st->execute($args);
        return $st;
    }
}
