<?php
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../models/MaestroModel.php';

class MaestroController {
    private $model;

    public function __construct() {
        $this->model = new MaestroModel();
    }

    public function registrar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        // Verificar CSRF
        $token = $_POST['_csrf_token'] ?? '';
        if (!verify_csrf($token)) {
            error_log('CSRF token mismatch in MaestroController::registrar');
            echo "<script>alert(" . json_encode('❌ Token CSRF inválido. Refresca la página e intenta de nuevo.') . ");</script>";
            return;
        }

        // Leer y sanitizar entradas
        $tabla  = trim((string) filter_input(INPUT_POST, 'tabla', FILTER_UNSAFE_RAW));
        $campo  = trim((string) filter_input(INPUT_POST, 'campo', FILTER_UNSAFE_RAW));
        $valorRaw = trim((string) filter_input(INPUT_POST, 'valor', FILTER_UNSAFE_RAW));

        // Validaciones: solo identificadores simples para tabla/campo (letras, números y guión bajo)
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $tabla) || !preg_match('/^[a-zA-Z0-9_]+$/', $campo)) {
            echo "<script>alert(" . json_encode('Parámetros inválidos.') . ");</script>";
            return;
        }

        // Lista blanca de tablas permitidas
        $allowedTables = [
            'categorias',
            'estados_operativos',
            'ubicaciones',
            'marcas',
            'tipos'
        ];

        if (!in_array($tabla, $allowedTables, true)) {
            echo "<script>alert(" . json_encode('Tabla no permitida.') . ");</script>";
            return;
        }

        // Sanitizar valor y limitar tamaño
        $valor = trim(strip_tags($valorRaw));
        if ($valor === '' || mb_strlen($valor) > 255) {
            echo "<script>alert(" . json_encode('El valor es obligatorio y debe tener como máximo 255 caracteres.') . ");</script>";
            return;
        }

        try {
            $ok = $this->model->agregarMaestro($tabla, $campo, $valor);
            if ($ok) {
                echo "<script>alert(" . json_encode('✅ Registro agregado correctamente') . ");</script>";
            } else {
                echo "<script>alert(" . json_encode('❌ Error al agregar el registro') . ");</script>";
            }
        } catch (Throwable $e) {
            error_log('MaestroController::registrar error: ' . $e->getMessage());
            echo "<script>alert(" . json_encode('❌ Ocurrió un error al procesar la solicitud.') . ");</script>";
        }
    }

    public function listar($tabla) {
        if (!preg_match('/^[a-zA-Z0-9_]+$/', (string)$tabla)) {
            return [];
        }

        $allowedTables = [
            'categorias',
            'estados_operativos',
            'ubicaciones',
            'marcas',
            'tipos'
        ];

        if (!in_array($tabla, $allowedTables, true)) {
            return [];
        }

        try {
            return $this->model->obtenerMaestro($tabla);
        } catch (Throwable $e) {
            error_log('MaestroController::listar error: ' . $e->getMessage());
            return [];
        }
    }
}
?>
