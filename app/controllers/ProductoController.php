<?php
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../models/ProductoModel.php';

/**
 * CONTROLADOR: ProductoController
 * Recibe los datos del formulario y llama al modelo
 */
class ProductoController {
    private $model;

    public function __construct() {
        $this->model = new ProductoModel();
    }

    public function registrar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        // Verificar CSRF
        $token = $_POST['_csrf_token'] ?? '';
        if (!verify_csrf($token)) {
            error_log('CSRF token mismatch in ProductoController::registrar');
            echo "<script>alert(" . json_encode('❌ Token CSRF inválido. Refresca la página e intenta de nuevo.') . ");</script>";
            return;
        }

        // Saneamiento
        $nombre = trim((string) filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
        $idTipo = filter_input(INPUT_POST, 'id_tipo_producto', FILTER_VALIDATE_INT);
        $idColor = filter_input(INPUT_POST, 'id_color', FILTER_VALIDATE_INT);
        $idTalla = filter_input(INPUT_POST, 'id_talla', FILTER_VALIDATE_INT);
        $idGenero = filter_input(INPUT_POST, 'id_genero', FILTER_VALIDATE_INT);
        $unidadMedida = trim((string) filter_input(INPUT_POST, 'unidad_medida', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
        $precioRaw = filter_input(INPUT_POST, 'precio_unitario', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $stockRaw = filter_input(INPUT_POST, 'stock', FILTER_DEFAULT);

        // Validación
        $errors = [];

        if ($nombre === '') {
            $errors[] = 'El nombre es obligatorio.';
        }
        if ($idTipo === false || $idTipo === null) {
            $errors[] = 'Tipo de producto inválido.';
        }
        if ($idColor === false || $idColor === null) {
            $errors[] = 'Color inválido.';
        }
        if ($unidadMedida === '') {
            $errors[] = 'Unidad de medida es obligatoria.';
        }

        $precio = $precioRaw !== null && $precioRaw !== false ? floatval(str_replace(',', '.', $precioRaw)) : null;
        if ($precio === null || !is_numeric($precio) || $precio < 0) {
            $errors[] = 'Precio unitario inválido.';
        }

        $stock = filter_var($stockRaw, FILTER_VALIDATE_INT, ["options" => ["min_range" => 0]]);
        if ($stock === false || $stock === null) {
            $errors[] = 'Stock inválido. Debe ser entero >= 0.';
        }

        if (!empty($errors)) {
            $msg = htmlspecialchars($errors[0], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            echo "<script>alert(" . json_encode("❌ {$msg}") . ");</script>";
            return;
        }

        // Preparar datos para el modelo (usar null cuando corresponda)
        $data = [
            ':nombre' => $nombre,
            ':id_tipo_producto' => (int) $idTipo,
            ':id_color' => (int) $idColor,
            ':id_talla' => $idTalla !== false && $idTalla !== null ? (int) $idTalla : null,
            ':id_genero' => $idGenero !== false && $idGenero !== null ? (int) $idGenero : null,
            ':unidad_medida' => $unidadMedida,
            ':precio_unitario' => $precio,
            ':stock' => (int) $stock
        ];

        try {
            $ok = $this->model->registrarProducto($data);
            if ($ok) {
                echo "<script>alert(" . json_encode('✅ Producto registrado exitosamente') . ");</script>";
            } else {
                echo "<script>alert(" . json_encode('❌ Error al registrar el producto') . ");</script>";
            }
        } catch (Throwable $e) {
            error_log('ProductoController::registrar error: ' . $e->getMessage());
            echo "<script>alert(" . json_encode('❌ Ocurrió un error al procesar la solicitud.') . ");</script>";
        }
    }

    public function listar() {
        try {
            return $this->model->obtenerProductos();
        } catch (Throwable $e) {
            error_log('ProductoController::listar error: ' . $e->getMessage());
            return [];
        }
    }
}
?>
