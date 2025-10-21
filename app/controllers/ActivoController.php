<?php
require_once __DIR__ . '/../models/ActivoModel.php';

class ActivoController {
    private $model;

    public function __construct() {
        $this->model = new ActivoModel();
    }

    public function registrar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                ':nombre_activo' => $_POST['nombre_activo'],
                ':categoria' => $_POST['categoria'],
                ':estado_operativo' => $_POST['estado_operativo'],
                ':ubicacion' => $_POST['ubicacion'],
                ':cantidad' => $_POST['cantidad'],
                ':id_usuario_responsable' => 1 // Temporal, se reemplazará con el usuario logueado
            ];

            if ($this->model->registrarActivo($data)) {
                echo "<script>alert('✅ Activo registrado correctamente');</script>";
            } else {
                echo "<script>alert('❌ Error al registrar el activo');</script>";
            }
        }
    }

    public function listar() {
        return $this->model->obtenerActivos();
    }
}
?>
