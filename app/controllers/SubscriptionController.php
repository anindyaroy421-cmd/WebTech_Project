<?php
class SubscriptionController extends Controller {
    private const PREFERENCES = ['All', 'Shirt', 'T-Shirt'];

    public function page(): void {
        $csrf = $_SESSION['csrf'];
        require ROOT . '/app/views/subscription.php';
    }
    public function show(): void {
        $this->respond($this->email(), 'OK');
    }
    public function save(): void {
        $email = $this->email();
        $preference = $this->input('preference');
        if (!in_array($preference, self::PREFERENCES, true)) self::json(false, 'Invalid preference.', [], 422);
        (new Subscription())->save($email, $preference);
        $this->respond($email, 'Subscription saved.');
    }
    public function cancel(): void {
        $email = $this->email();
        (new Subscription())->cancel($email);
        $this->respond($email, 'You are unsubscribed.');
    }
    // The email always comes from the logged-in account, never from the request
    private function email(): string {
        $user = $_SESSION['user'] ?? null;
        $email = $user ? (new Subscription())->emailOf($user['id']) : null;
        if (!$email) self::json(false, 'Please login first.', [], 401);
        return $email;
    }
    private function respond(string $email, string $message): void {
        $sub = (new Subscription())->find($email);
        $offers = [];
        if ($sub) {
            $all = (new Product())->search('', $sub['preference'], '');
            $offers = array_values(array_filter($all, fn($p) => $p['discount'] > 0));
        }
        self::json(true, $message, ['email' => $email, 'subscription' => $sub, 'offers' => $offers]);
    }
}
