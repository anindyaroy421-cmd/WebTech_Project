<?php
class Delivery extends Model {
    // Returns the new delivery id, or 0 if the partner is not available
    public function create(int $partnerId, string $name, string $phone, string $pickup, string $dropoff): int {
        $st = $this->run("INSERT INTO deliveries (partner_id, customer_name, customer_phone, pickup, dropoff)
            SELECT id, ?, ?, ?, ? FROM delivery_partners WHERE id=? AND status='Active'", [$name, $phone, $pickup, $dropoff, $partnerId]);
        return $st->rowCount() === 1 ? (int) db()->lastInsertId() : 0;
    }
    // A partner can close only their own pending delivery
    public function close(int $id, int $partnerId, string $status): bool {
        return $this->run("UPDATE deliveries SET status=?, cancelled_by=? WHERE id=? AND partner_id=? AND status='Pending'",
            [$status, $status === 'Cancelled' ? 'Delivery Man' : null, $id, $partnerId])->rowCount() === 1;
    }
    public function cancelByCustomer(int $id, string $phone): bool {
        return $this->run("UPDATE deliveries SET status='Cancelled', cancelled_by='Customer'
            WHERE id=? AND customer_phone=? AND status='Pending'", [$id, $phone])->rowCount() === 1;
    }
    public function findForCustomer(int $id, string $phone): ?array {
        return $this->run("SELECT d.id, d.status, d.cancelled_by, p.name AS partner_name, p.phone AS partner_phone
            FROM deliveries d JOIN delivery_partners p ON p.id=d.partner_id WHERE d.id=? AND d.customer_phone=?", [$id, $phone])->fetch() ?: null;
    }
    // partnerId 0 = all deliveries (admin)
    public function all(int $partnerId = 0): array {
        return $this->run("SELECT d.*, p.name AS partner_name FROM deliveries d JOIN delivery_partners p ON p.id=d.partner_id
            WHERE ?=0 OR d.partner_id=? ORDER BY d.id DESC", [$partnerId, $partnerId])->fetchAll();
    }
    public static function countByStatus(array $rows): array {
        return array_merge(['Pending' => 0, 'Delivered' => 0, 'Cancelled' => 0], array_count_values(array_column($rows, 'status')));
    }
}
