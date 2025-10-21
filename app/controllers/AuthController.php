<?php
require_once __DIR__ . '/../models/Usuario.php';

class AuthController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
        session_start();
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuario = new Usuario($this->db);
            $usuario->email = trim($_POST['email']);
            $usuario->password = trim($_POST['password']);
            $user = $usuario->login();

            if ($user) {
                session_regenerate_id(true);
                $_SESSION['usuario_id'] = $user['id'];
                $_SESSION['nombre'] = $user['nombre'];
                $_SESSION['ultimo_acceso'] = time();
                header('Location: ../productos/index.php');
                exit;
            } else {
                $error = "Credenciales incorrectas";
                include '../views/auth/login.php';
            }
        } else {
            include '../views/auth/login.php';
        }
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuario = new Usuario($this->db);
            $usuario->nombre = htmlspecialchars(trim($_POST['nombre']));
            $usuario->email = htmlspecialchars(trim($_POST['email']));
            $usuario->password = trim($_POST['password']);

            $resultado = $usuario->registrar();

            if ($resultado === true) {
                $mensaje = "Registro exitoso, inicia sesión.";
                include '../views/auth/login.php';
            } else {
                $error = $resultado;
                include '../views/auth/register.php';
            }
        } else {
            include '../views/auth/register.php';
        }
    }

    public function logout() {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
        header('Location: ../../index.php');
    }
}
?>
