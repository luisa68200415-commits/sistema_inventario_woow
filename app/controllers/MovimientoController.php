<?php
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../models/MovimientoModel.php';

class MovimientoController {
    private $model;

    public function __construct() {
        $this->model = new MovimientoModel();
    }

    public function registrar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        // Verificar CSRF
        $token = $_POST['_csrf_token'] ?? '';
        if (!verify_csrf($token)) {
            error_log('CSRF token mismatch in MovimientoController::registrar');
            echo "<script>alert(" . json_encode('❌ Token CSRF inválido. Refresca la página e intenta de nuevo.') . ");</script>";
            return;
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Obtener usuario logueado (fallback a 1 solo para desarrollo)
        $idUsuario = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 1;

        // Saneamiento y validación
        $idProductoRaw = filter_input(INPUT_POST, 'id_producto', FILTER_DEFAULT);
        $tipoRaw = filter_input(INPUT_POST, 'tipo_movimiento', FILTER_UNSAFE_RAW);
        $cantidadRaw = filter_input(INPUT_POST, 'cantidad', FILTER_DEFAULT);

        $idProducto = filter_var($idProductoRaw, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
        $cantidad = filter_var($cantidadRaw, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
        $tipo = trim((string) $tipoRaw);

        $allowedTypes = ['entrada', 'salida'];

        if ($idProducto === false || $idProducto === null) {
            echo "<script>alert(" . json_encode('El producto seleccionado no es válido.') . ");</script>";
            return;
        }

        if (!in_array($tipo, $allowedTypes, true)) {
            echo "<script>alert(" . json_encode('Tipo de movimiento inválido.') . ");</script>";
            return;
        }

        if ($cantidad === false || $cantidad === null) {
            echo "<script>alert(" . json_encode('La cantidad debe ser un número entero mayor o igual a 1.') . ");</script>";
            return;
        }

        $data = [
            ':id_usuario' => $idUsuario,
            ':id_producto' => $idProducto,
            ':tipo_movimiento' => $tipo,
            ':cantidad' => $cantidad
        ];

        try {
            $ok = $this->model->registrarMovimiento($data);
            if ($ok) {
                echo "<script>alert(" . json_encode('✅ Movimiento registrado') . ");</script>";
            } else {
                echo "<script>alert(" . json_encode('❌ Error al registrar movimiento') . ");</script>";
            }
        } catch (Throwable $e) {
            error_log('MovimientoController::registrar error: ' . $e->getMessage());
            echo "<script>alert(" . json_encode('❌ Ocurrió un error al procesar la solicitud.') . ");</script>";
        }
    }

    public function listar() {
        try {
            return $this->model->obtenerMovimientos();
        } catch (Throwable $e) {
            error_log('MovimientoController::listar error: ' . $e->getMessage());
            return [];
        }
    }
}
?>
