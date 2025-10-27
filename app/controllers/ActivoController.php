<?php
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../models/ActivoModel.php';

class ActivoController {
    private $model;

    public function __construct() {
        $this->model = new ActivoModel();
    }

    public function registrar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        // Verificar CSRF
        $token = $_POST['_csrf_token'] ?? '';
        if (!verify_csrf($token)) {
            error_log('CSRF token mismatch in ActivoController::registrar');
            echo "<script>alert(" . json_encode('❌ Token CSRF inválido. Refresca la página e intenta de nuevo.') . ");</script>";
            return;
        }

        // Asegurar que la sesión esté iniciada para obtener el usuario responsable
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Saneamiento y validación básica
        $nombre = trim((string) filter_input(INPUT_POST, 'nombre_activo', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
        $categoria = trim((string) filter_input(INPUT_POST, 'categoria', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
        $estado = trim((string) filter_input(INPUT_POST, 'estado_operativo', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
        $ubicacion = trim((string) filter_input(INPUT_POST, 'ubicacion', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
        $cantidadRaw = filter_input(INPUT_POST, 'cantidad', FILTER_DEFAULT);
        $cantidad = filter_var($cantidadRaw, FILTER_VALIDATE_INT, ["options" => ["min_range" => 0]]);

        $errors = [];

        if ($nombre === '') {
            $errors[] = 'El nombre del activo es obligatorio.';
        }
        if ($cantidad === false || $cantidad === null) {
            $errors[] = 'La cantidad debe ser un número entero no negativo.';
        }

        if (!empty($errors)) {
            $msg = htmlspecialchars($errors[0], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            echo "<script>alert(" . json_encode("❌ {$msg}") . ");</script>";
            return;
        }

        // Obtener usuario responsable desde la sesión si existe, si no usar 1 como fallback temporal
        $idUsuario = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 1;

        $data = [
            ':nombre_activo' => $nombre,
            ':categoria' => $categoria,
            ':estado_operativo' => $estado,
            ':ubicacion' => $ubicacion,
            ':cantidad' => $cantidad,
            ':id_usuario_responsable' => $idUsuario
        ];

        try {
            $ok = $this->model->registrarActivo($data);
            if ($ok) {
                echo "<script>alert(" . json_encode('✅ Activo registrado correctamente') . ");</script>";
            } else {
                echo "<script>alert(" . json_encode('❌ Error al registrar el activo') . ");</script>";
            }
        } catch (Throwable $e) {
            error_log('ActivoController::registrar error: ' . $e->getMessage());
            echo "<script>alert(" . json_encode('❌ Ocurrió un error al procesar la solicitud.') . ");</script>";
        }
    }

    public function listar() {
        return $this->model->obtenerActivos();
    }
}
?>
