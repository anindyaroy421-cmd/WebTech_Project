<?php
class NewsletterController extends Controller {
    public function subscribe(): void {
        $email = strtolower($this->input('email'));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150)
            self::json(false, 'Please enter a valid email address.', [], 422);
        if (!(new Subscriber())->add($email)) self::json(false, 'This email is already subscribed.', [], 409);
        self::json(true, 'Thanks for subscribing!', [], 201);
    }
}
