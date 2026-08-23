<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 7200,
        'path'     => '/',
        'secure'   => false,    // Set true when HTTPS is enabled
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    session_start();
}

function requireStudent(): void {
    if (empty($_SESSION['student_id'])) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'] ?? '';
        header('Location: /aatol/student/login.php');
        exit;
    }
}

function requireAdmin(): void {
    if (empty($_SESSION['admin_id'])) {
        header('Location: /aatol/admin/login.php');
        exit;
    }
}

function studentLoggedIn(): bool {
    return !empty($_SESSION['student_id']);
}

function adminLoggedIn(): bool {
    return !empty($_SESSION['admin_id']);
}

function csrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfField(): string {
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrfToken(), ENT_QUOTES) . '">';
}

function verifyCsrf(string $token): bool {
    return !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function setFlash(string $type, string $msg): void {
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function getFlash(): ?array {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

function renderFlash(): string {
    $f = getFlash();
    if (!$f) return '';
    $map = [
        'success' => 'flash-success',
        'error'   => 'flash-error',
        'warning' => 'flash-warning',
        'info'    => 'flash-info',
    ];
    $cls = $map[$f['type']] ?? 'flash-info';
    $msg = htmlspecialchars($f['msg'], ENT_QUOTES, 'UTF-8');
    return '<div class="flash-msg ' . $cls . '" role="alert">'
         . '<span>' . $msg . '</span>'
         . '<button class="flash-close" onclick="this.parentElement.remove()">&times;</button>'
         . '</div>';
}
