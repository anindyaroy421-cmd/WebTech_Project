<?php
function e($value): string { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
function go(string $route): void { header("Location: index.php?r=$route"); exit; }
function csrfField(): string { return '<input type="hidden" name="token" value="' . e($_SESSION['csrf']) . '">'; }
function requireAdmin(): void {
    if (empty($_SESSION['admin'])) go('admin');
    header('Cache-Control: no-store');
}
