<?php
class DeliveryController extends Controller {
    private Partner $partners;
    private Delivery $deliveries;
    public function __construct() {
        $this->partners = new Partner();
        $this->deliveries = new Delivery();
    }

    /* ----- Pages ----- */
    // A logged-in partner updates their own record; everyone else registers
    public function register(array $errors = [], ?array $old = null): void {
        $current = $this->currentPartner();
        $formMessage = $_SESSION['partner_form_msg'] ?? '';
        unset($_SESSION['partner_form_msg']);
        $this->view('delivery/register', [
            'isPartner' => (bool) $current, 'errors' => $errors, 'formMessage' => $formMessage,
            'old' => $old ?? $current ?? ['status' => 'Active'], 'statusOptions' => Partner::STATUSES,
            'choices' => ['status' => ['Status', Partner::STATUSES], 'availability' => ['Availability', ['Part Time', 'Full Time']],
                'vehicle' => ['Vehicle', ['Bike', 'Cycle']]],
            'subtitle' => 'Partner Register']);
    }
    public function save(): void {
        $current = $this->currentPartner();
        $d = [];
        foreach (['status', 'availability', 'vehicle', 'name', 'phone', 'address', 'experience', 'gender'] as $k) $d[$k] = $this->input($k);
        $password = $this->input('password', false);
        $errors = [];
        if (!in_array($d['status'], Partner::STATUSES, true)) $errors['status'] = 'Select your status.';
        if (!in_array($d['availability'], ['Part Time', 'Full Time'], true)) $errors['availability'] = 'Select your availability.';
        if (!in_array($d['vehicle'], ['Bike', 'Cycle'], true)) $errors['vehicle'] = 'Select your vehicle.';
        if (!$this->validName($d['name'])) $errors['name'] = 'Enter a valid name.';
        if (!$this->validPhone($d['phone'])) $errors['phone'] = 'Enter a valid 11-digit number (01XXXXXXXXX).';
        if (!$current && (strlen($password) < 6 || strlen($password) > 72)) $errors['password'] = 'Password must be 6-72 characters.';
        if ($d['address'] === '' || mb_strlen($d['address']) > 255) $errors['address'] = 'Enter your city or area.';
        if (!in_array($d['experience'], Partner::EXPERIENCE, true)) $errors['experience'] = 'Select your experience.';
        if (!in_array($d['gender'], Partner::GENDERS, true)) $errors['gender'] = 'Select a gender.';
        $other = $errors ? null : $this->partners->findByPhone($d['phone']);
        if ($other && (int) $other['id'] !== (int) ($current['id'] ?? 0)) $errors['phone'] = 'This phone number is already registered.';
        if ($errors) { $this->register($errors, $d); return; }

        if ($current) {
            $this->partners->update((int) $current['id'], $d);
            $_SESSION['partner_msg'] = 'Profile updated successfully.';
            go('delivery/account');
        }
        $this->partners->register($d, $password);
        $_SESSION['partner_form_msg'] = 'Registration successful. You can now use Partner Login.';
        go('delivery');
    }
    public function login(): void {
        if ($this->currentPartner()) go('delivery/account');
        $loginError = '';
        $partnerPhone = is_string($_COOKIE['RememberedPartner'] ?? null) ? $_COOKIE['RememberedPartner'] : '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $partnerPhone = $this->input('PartnerPhone');
            $account = $this->partners->findByPhone($partnerPhone);
            if ($account && password_verify($this->input('PartnerPassword', false), $account['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['partner_id'] = (int) $account['id'];
                $keep = isset($_POST['RememberUsername']);
                setcookie('RememberedPartner', $keep ? $partnerPhone : '',
                    ['expires' => time() + ($keep ? 604800 : -3600), 'httponly' => true, 'samesite' => 'Lax']);
                go('delivery/account');
            }
            $loginError = 'Wrong phone or password.';
        }
        $this->view('delivery/login', compact('loginError', 'partnerPhone') + ['subtitle' => 'Partner Login']);
    }
    public function logout(): void {
        unset($_SESSION['partner_id']);
        session_regenerate_id(true);
        go('delivery/login');
    }
    public function account(): void {
        $partner = $this->currentPartner() ?? go('delivery/login');
        header('Cache-Control: no-store');
        $message = $_SESSION['partner_msg'] ?? '';
        unset($_SESSION['partner_msg']);
        $this->view('delivery/account', ['partner' => $partner, 'message' => $message,
            'stats' => $this->partners->stats(), 'subtitle' => 'Partner Dashboard']);
    }
    public function remove(): void {
        $partner = $this->currentPartner() ?? go('delivery/login');
        $this->partners->remove((int) $partner['id']);
        unset($_SESSION['partner_id']);
        $_SESSION['partner_form_msg'] = 'Your account was removed.';
        go('delivery');
    }

    /* ----- Admin ----- */
    public function dashboard(): void {
        requireAdmin();
        $counts = [];
        foreach ($this->deliveries->all() as $d) $counts[$d['partner_id']][] = $d;
        $search = is_string($_GET['search'] ?? null) ? trim($_GET['search']) : '';
        $message = $_SESSION['dashboard_msg'] ?? '';
        unset($_SESSION['dashboard_msg']);
        $this->view('delivery/dashboard', ['counts' => $counts, 'search' => $search, 'message' => $message,
            'partners' => $this->partners->search($search), 'subtitle' => 'Admin Dashboard']);
    }
    public function edit(string $message = ''): void {
        requireAdmin();
        $id = $this->queryId();
        $partner = $this->partners->find($id);
        if (!$partner) { http_response_code(404); exit('Delivery partner not found.'); }
        $this->view('delivery/edit', compact('id', 'partner', 'message') + ['subtitle' => 'Edit Delivery Partner']);
    }
    public function update(): void {
        requireAdmin();
        $id = $this->queryId();
        $name = $this->input('name');
        $phone = $this->input('phone');
        $vehicle = $this->input('vehicle');
        $other = $this->partners->findByPhone($phone);
        if (!$this->validName($name) || !$this->validPhone($phone) || !in_array($vehicle, Partner::VEHICLES, true)) {
            $this->edit('Enter a valid name, 11-digit phone and vehicle.');
        } elseif ($other && (int) $other['id'] !== $id) {
            $this->edit('This phone number is already used.');
        } else {
            $this->partners->updateBasic($id, $name, $phone, $vehicle);
            $_SESSION['dashboard_msg'] = 'Delivery partner updated.';
            go('delivery/dashboard');
        }
    }
    public function delete(): void {
        requireAdmin();
        $this->partners->remove((int) $this->input('id'));
        $_SESSION['dashboard_msg'] = 'Delivery partner deleted.';
        go('delivery/dashboard');
    }

    /* ----- JSON API ----- */
    public function checkPhone(): void {
        $phone = is_string($_GET['phone'] ?? null) ? $_GET['phone'] : '';
        if (!$this->validPhone($phone)) self::json(false, 'Invalid phone number.', [], 400);
        self::json(true, 'OK', ['exists' => (bool) $this->partners->findByPhone($phone)]);
    }
    public function stats(): void {
        $this->apiAdmin();
        self::json(true, 'OK', $this->partners->stats());
    }
    public function search(): void {
        $this->apiAdmin();
        $text = is_string($_GET['search'] ?? null) ? trim($_GET['search']) : '';
        self::json(true, 'OK', ['partners' => $text === '' ? [] : $this->partners->search($text)]);
    }
    // ?view=partner shows only that partner's rides; otherwise the admin sees all
    public function list(): void {
        if (($_GET['view'] ?? '') === 'partner') {
            $partner = $this->currentPartner() ?? self::json(false, 'Please log in.', [], 403);
            $role = 'partner';
            $rows = $this->deliveries->all((int) $partner['id']);
        } else {
            $this->apiAdmin();
            $role = 'admin';
            $rows = $this->deliveries->all();
        }
        self::json(true, 'OK', ['role' => $role, 'totals' => Delivery::countByStatus($rows), 'rows' => $rows]);
    }
    public function setStatus(): void {
        $partner = $this->currentPartner() ?? self::json(false, 'Please log in.', [], 403);
        $status = $this->input('status');
        if (!in_array($status, ['Delivered', 'Cancelled'], true)
            || !$this->deliveries->close((int) $this->input('id'), (int) $partner['id'], $status))
            self::json(false, 'This delivery is already closed.', [], 409);
        self::json(true, 'Delivery updated.');
    }
    public function partners(): void {
        self::json(true, 'OK', ['partners' => $this->partners->active()]);
    }
    public function request(): void {
        $name = $this->input('customer_name');
        $phone = $this->input('customer_phone');
        $pickup = $this->input('pickup');
        $dropoff = $this->input('dropoff');
        if ($name === '' || mb_strlen($name) > 100 || !$this->validPhone($phone)
            || $pickup === '' || mb_strlen($pickup) > 255 || $dropoff === '' || mb_strlen($dropoff) > 255)
            self::json(false, 'Fill in every field with a valid phone number.', [], 422);
        $id = $this->deliveries->create((int) $this->input('partner_id'), $name, $phone, $pickup, $dropoff);
        if (!$id) self::json(false, 'This delivery partner is not available.', [], 409);
        self::json(true, 'Request sent.', ['delivery_id' => $id], 201);
    }
    public function cancel(): void {
        if (!$this->deliveries->cancelByCustomer((int) $this->input('delivery_id'), $this->input('customer_phone')))
            self::json(false, 'This ride cannot be cancelled.', [], 409);
        self::json(true, 'Ride cancelled.');
    }
    public function status(): void {
        $phone = is_string($_GET['customer_phone'] ?? null) ? $_GET['customer_phone'] : '';
        $row = $this->deliveries->findForCustomer((int) ($_GET['delivery_id'] ?? 0), $phone);
        if (!$row) self::json(false, 'Delivery not found.', [], 404);
        self::json(true, 'OK', $row);
    }

    /* ----- Helpers ----- */
    private function currentPartner(): ?array {
        return empty($_SESSION['partner_id']) ? null : $this->partners->find($_SESSION['partner_id']);
    }
    private function apiAdmin(): void {
        if (empty($_SESSION['admin'])) self::json(false, 'Access denied.', [], 403);
    }
    private function queryId(): int { return (int) (is_string($_GET['id'] ?? null) ? $_GET['id'] : 0); }
    private function validPhone(string $p): bool { return (bool) preg_match('/^01[3-9][0-9]{8}$/', $p); }
    private function validName(string $n): bool { return mb_strlen($n) <= 100 && preg_match("/^[\\p{L}\\p{M} '.-]+$/u", $n); }
}
