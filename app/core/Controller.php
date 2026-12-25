<?php
class Controller {
    public static function json(bool $success, string $message = '', array $data = [], int $status = 200): void {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        $out = ['success' => $success, 'message' => $message];
        if ($success) $out['data'] = (object) $data;
        elseif ($data) $out['errors'] = $data;
        echo json_encode($out);
        exit;
    }
    public function checkCsrf(): void {
        if (!hash_equals($_SESSION['csrf'], $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''))
            self::json(false, 'Session expired. Please refresh the page.', [], 403);
    }
    // Reads a field from the JSON request body as a trimmed string
    protected function input(string $key, bool $trim = true): string {
        static $body = null;
        $body ??= json_decode(file_get_contents('php://input'), true) ?: [];
        $v = $body[$key] ?? '';
        if (!is_scalar($v)) return '';
        return $trim ? trim((string) $v) : (string) $v;
    }
}
