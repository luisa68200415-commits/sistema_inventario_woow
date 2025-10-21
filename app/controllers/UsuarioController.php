<?php
require_once __DIR__ . '/../models/UsuarioModel.php';

class UsuarioController {
    private $model;

    public function __construct() {
        $this->model = new UsuarioModel();
        session_start();
    }

    // Registro de nuevo usuario
    public function registrar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registrar'])) {
            $correo = trim($_POST['correo']);
            $password = password_hash($_POST['contraseña'], PASSWORD_BCRYPT);

            $data = [
                ':nombre' => $_POST['nombre'],
                ':apellido' => $_POST['apellido'],
                ':correo' => $correo,
                ':contraseña' => $password,
                ':rol' => 'empleado'
            ];

            if ($this->model->registrar($data)) {
                echo "<script>alert('✅ Usuario registrado con éxito'); window.location='login.php';</script>";
            } else {
                echo "<script>alert('❌ Error al registrar');</script>";
            }
        }
    }

    // Login seguro
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
            $correo = $_POST['correo'];
            $password = $_POST['contraseña'];

            $usuario = $this->model->obtenerPorCorreo($correo);

            if ($usuario && password_verify($password, $usuario['contraseña'])) {
                $_SESSION['usuario'] = [
                    'id' => $usuario['id_usuario'],
                    'nombre' => $usuario['nombre'],
                    'rol' => $usuario['rol']
                ];
                echo "<script>alert('✅ Bienvenido {$usuario['nombre']}'); window.location='../../index.php';</script>";
            } else {
                echo "<script>alert('❌ Credenciales incorrectas');</script>";
            }
        }
    }

    public function logout() {
        session_destroy();
        header("Location: login.php");
        exit;
    }
}
?>
