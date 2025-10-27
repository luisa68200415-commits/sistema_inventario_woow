<?php
require_once __DIR__ . '/../models/Usuario.php';

class AuthController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            include __DIR__ . '/../views/auth/login.php';
            return;
        }

        $email = trim((string) filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
        $password = trim((string) filter_input(INPUT_POST, 'password', FILTER_UNSAFE_RAW));

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
            $error = 'Email o contraseña inválidos.';
            include __DIR__ . '/../views/auth/login.php';
            return;
        }

        $usuario = new Usuario($this->db);
        $usuario->email = $email;
        $usuario->password = $password;

        try {
            $user = $usuario->login();
        } catch (Throwable $e) {
            error_log('AuthController::login error: ' . $e->getMessage());
            $error = 'Error en el servidor. Intenta más tarde.';
            include __DIR__ . '/../views/auth/login.php';
            return;
        }

        if ($user) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) ($user['id'] ?? 0);
            $_SESSION['usuario_id'] = (int) ($user['id'] ?? 0);
            $_SESSION['nombre'] = $user['nombre'] ?? '';
            $_SESSION['ultimo_acceso'] = time();
            header('Location: ../productos/index.php');
            exit;
        } else {
            $error = 'Credenciales incorrectas';
            include __DIR__ . '/../views/auth/login.php';
        }
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            include __DIR__ . '/../views/auth/register.php';
            return;
        }

        $nombre = trim((string) filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_SPECIAL_CHARS));
        $email = trim((string) filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
        $password = trim((string) filter_input(INPUT_POST, 'password', FILTER_UNSAFE_RAW));
        $passwordConfirm = trim((string) filter_input(INPUT_POST, 'password_confirm', FILTER_UNSAFE_RAW));

        if ($nombre === '' || $email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
            $error = 'Completa todos los campos correctamente.';
            include __DIR__ . '/../views/auth/register.php';
            return;
        }

        if ($password !== $passwordConfirm) {
            $error = 'Las contraseñas no coinciden.';
            include __DIR__ . '/../views/auth/register.php';
            return;
        }

        if (strlen($password) < 6) {
            $error = 'La contraseña debe tener al menos 6 caracteres.';
            include __DIR__ . '/../views/auth/register.php';
            return;
        }

        $usuario = new Usuario($this->db);
        $usuario->nombre = $nombre;
        $usuario->email = $email;
        $usuario->password = $password;

        try {
            $resultado = $usuario->registrar();
        } catch (Throwable $e) {
            error_log('AuthController::register error: ' . $e->getMessage());
            $error = 'Error en el servidor. Intenta más tarde.';
            include __DIR__ . '/../views/auth/register.php';
            return;
        }

        if ($resultado === true) {
            $mensaje = 'Registro exitoso, inicia sesión.';
            include __DIR__ . '/../views/auth/login.php';
        } else {
            $error = $resultado;
            include __DIR__ . '/../views/auth/register.php';
        }
    }

    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }
        session_destroy();
        header('Location: ../../index.php');
        exit;
    }
}
?>
