<?php
// Utilidades pequeñas: CSRF y escape
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Genera/retorna token CSRF en sesión
 * @return string
 */
function csrf_token(): string {
    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf_token'];
}

/**
 * Imprime campo hidden con token CSRF
 */
function csrf_field(): void {
    $t = csrf_token();
    echo '<input type="hidden" name="_csrf_token" value="' . htmlspecialchars($t, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '">';
}

/**
 * Verifica token CSRF y lo invalida (single-use optional)
 */
function verify_csrf(string $token): bool {
    if (empty($_SESSION['_csrf_token'])) {
        return false;
    }
    $valid = hash_equals($_SESSION['_csrf_token'], $token);
    return $valid;
}

/**
 * Escapa salida HTML
 */
function e($str): string {
    return htmlspecialchars((string)$str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}