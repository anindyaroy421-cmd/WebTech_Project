<?php
class Partner extends Model {
    // Allowed choices. The form, the Controller and the database use the same values.
    public const STATUSES = ['Active', 'Non Active'];
    public const VEHICLES = ['Cycle', 'Bike', 'Walking', 'Drone', 'Robot'];
    public const EXPERIENCE = ['Fresher', '1-2 Years', '3-5 Years', '5+ Years'];
    public const GENDERS = ['Male', 'Female', 'Others'];
    private const LIST = "SELECT id, name, phone, vehicle, address, availability, experience FROM delivery_partners WHERE status <> 'Removed'";

    public function register(array $d, string $password): void {
        $this->run("INSERT INTO delivery_partners (name, phone, password_hash, vehicle, address, availability, experience, gender, status)
            VALUES (?,?,?,?,?,?,?,?,?)", [$d['name'], $d['phone'], password_hash($password, PASSWORD_DEFAULT), $d['vehicle'],
            $d['address'], $d['availability'], $d['experience'], $d['gender'], $d['status']]);
    }
    public function update(int $id, array $d): void {
        $this->run("UPDATE delivery_partners SET name=?, phone=?, vehicle=?, address=?, availability=?, experience=?, gender=?, status=?
            WHERE id=? AND status <> 'Removed'", [$d['name'], $d['phone'], $d['vehicle'], $d['address'], $d['availability'],
            $d['experience'], $d['gender'], $d['status'], $id]);
    }
    // Admin quick edit
    public function updateBasic(int $id, string $name, string $phone, string $vehicle): void {
        $this->run("UPDATE delivery_partners SET name=?, phone=?, vehicle=? WHERE id=? AND status <> 'Removed'", [$name, $phone, $vehicle, $id]);
    }
    public function findByPhone(string $phone): ?array {
        return $this->run("SELECT * FROM delivery_partners WHERE phone=?", [$phone])->fetch() ?: null;
    }
    public function find(int $id): ?array {
        return $this->run("SELECT * FROM delivery_partners WHERE id=? AND status <> 'Removed'", [$id])->fetch() ?: null;
    }
    public function search(string $text = ''): array {
        if ($text === '') return $this->run(self::LIST . " ORDER BY id")->fetchAll();
        $p = '%' . addcslashes($text, '%_\\') . '%';
        return $this->run(self::LIST . " AND (name LIKE ? OR phone LIKE ? OR address LIKE ?) ORDER BY id", [$p, $p, $p])->fetchAll();
    }
    // Public list for the customer page: only active partners
    public function active(): array {
        return $this->run("SELECT id, name, phone, address, vehicle, availability FROM delivery_partners WHERE status='Active' ORDER BY name")->fetchAll();
    }
    // Keeps the row so history stays; frees the phone and blocks the old login
    public function remove(int $id): void {
        $db = db();
        $db->beginTransaction();
        $this->run("UPDATE deliveries SET status='Cancelled', cancelled_by='Removed account' WHERE partner_id=? AND status='Pending'", [$id]);
        $this->run("UPDATE delivery_partners SET status='Removed', phone=CONCAT('X', id), password_hash='' WHERE id=?", [$id]);
        $db->commit();
    }
    public function stats(): array {
        $sums = ['fullTime' => "availability='Full Time'", 'partTime' => "availability='Part Time'", 'flexible' => "availability='Flexible'",
            'fresher' => "experience='Fresher'", 'active' => "status='Active'", 'nonActive' => "status='Non Active'",
            'bike' => "vehicle='Bike'", 'cycle' => "vehicle='Cycle'"];
        $sql = "SELECT COUNT(*) AS `total`";
        foreach ($sums as $alias => $cond) $sql .= ", SUM($cond) AS `$alias`";
        return array_map('intval', $this->run("$sql FROM delivery_partners WHERE status <> 'Removed'")->fetch());
    }
}
