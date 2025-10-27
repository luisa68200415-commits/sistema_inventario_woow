<?php
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../models/UsuarioModel.php';

class UsuarioController {
    private $model;

    public function __construct() {
        $this->model = new UsuarioModel();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Registro de nuevo usuario
    public function registrar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['registrar'])) {
            return;
        }

        // Verificar CSRF
        $token = $_POST['_csrf_token'] ?? '';
        if (!verify_csrf($token)) {
            error_log('CSRF token mismatch in UsuarioController::registrar');
            echo "<script>alert(" . json_encode('❌ Token CSRF inválido. Refresca la página e intenta de nuevo.') . ");</script>";
            return;
        }

        // Saneamiento y validación básica
        $nombre = trim((string) ($_POST['nombre'] ?? ''));
        $apellido = trim((string) ($_POST['apellido'] ?? ''));
        $correo = trim((string) ($_POST['correo'] ?? ''));
        $passwordRaw = (string) ($_POST['contraseña'] ?? '');

        if ($nombre === '' || $apellido === '' || $correo === '' || $passwordRaw === '') {
            echo "<script>alert(" . json_encode('❌ Completa todos los campos obligatorios.') . ");</script>";
            return;
        }

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            echo "<script>alert(" . json_encode('❌ Email inválido.') . ");</script>";
            return;
        }

        if (strlen($passwordRaw) < 6) {
            echo "<script>alert(" . json_encode('❌ La contraseña debe tener al menos 6 caracteres.') . ");</script>";
            return;
        }

        $passwordHash = password_hash($passwordRaw, PASSWORD_DEFAULT);

        $data = [
            ':nombre' => htmlspecialchars($nombre, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
            ':apellido' => htmlspecialchars($apellido, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
            ':correo' => $correo,
            ':contraseña' => $passwordHash,
            ':rol' => 'empleado'
        ];

        try {
            if ($this->model->registrar($data)) {
                echo "<script>alert(" . json_encode('✅ Usuario registrado con éxito') . "); window.location='login.php';</script>";
            } else {
                echo "<script>alert(" . json_encode('❌ Error al registrar') . ");</script>";
            }
        } catch (Throwable $e) {
            error_log('UsuarioController::registrar error: ' . $e->getMessage());
            echo "<script>alert(" . json_encode('❌ Error en el servidor. Intenta más tarde.') . ");</script>";
        }
    }

    // Login seguro
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['login'])) {
            return;
        }

        // Verificar CSRF
        $token = $_POST['_csrf_token'] ?? '';
        if (!verify_csrf($token)) {
            error_log('CSRF token mismatch in UsuarioController::login');
            echo "<script>alert(" . json_encode('❌ Token CSRF inválido. Refresca la página e intenta de nuevo.') . ");</script>";
            return;
        }

        $correo = trim((string) ($_POST['correo'] ?? ''));
        $password = (string) ($_POST['contraseña'] ?? '');

        if ($correo === '' || $password === '') {
            echo "<script>alert(" . json_encode('❌ Completa email y contraseña.') . ");</script>";
            return;
        }

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            echo "<script>alert(" . json_encode('❌ Email inválido.') . ");</script>";
            return;
        }

        try {
            $usuario = $this->model->obtenerPorCorreo($correo);
        } catch (Throwable $e) {
            error_log('UsuarioController::login error: ' . $e->getMessage());
            echo "<script>alert(" . json_encode('❌ Error en el servidor. Intenta más tarde.') . ");</script>";
            return;
        }

        if ($usuario && isset($usuario['contraseña']) && password_verify($password, $usuario['contraseña'])) {
            session_regenerate_id(true);
            $_SESSION['usuario'] = [
                'id' => $usuario['id_usuario'] ?? $usuario['id'] ?? 0,
                'nombre' => $usuario['nombre'] ?? '',
                'rol' => $usuario['rol'] ?? ''
            ];
            $nombreCli = $usuario['nombre'] ?? '';
            echo "<script>alert(" . json_encode("✅ Bienvenido {$nombreCli}") . "); window.location='../../index.php';</script>";
            exit;
        } else {
            echo "<script>alert(" . json_encode('❌ Credenciales incorrectas') . ");</script>";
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
        header("Location: login.php");
        exit;
    }
}
?>
