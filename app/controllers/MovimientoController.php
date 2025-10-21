<?php
require_once __DIR__ . '/../models/MovimientoModel.php';

class MovimientoController {
    private $model;

    public function __construct() {
        $this->model = new MovimientoModel();
    }

    public function registrar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                ':id_usuario' => 1, // Temporal (usuario logueado)
                ':id_producto' => $_POST['id_producto'],
                ':tipo_movimiento' => $_POST['tipo_movimiento'],
                ':cantidad' => $_POST['cantidad']
            ];

            if ($this->model->registrarMovimiento($data)) {
                echo "<script>alert('✅ Movimiento registrado');</script>";
            } else {
                echo "<script>alert('❌ Error al registrar movimiento');</script>";
            }
        }
    }

    public function listar() {
        return $this->model->obtenerMovimientos();
    }
}
?>
