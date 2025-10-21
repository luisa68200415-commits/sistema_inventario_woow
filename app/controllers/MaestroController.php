<?php
require_once __DIR__ . '/../models/MaestroModel.php';

class MaestroController {
    private $model;

    public function __construct() {
        $this->model = new MaestroModel();
    }

    public function registrar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tabla = $_POST['tabla'];
            $campo = $_POST['campo'];
            $valor = trim($_POST['valor']);

            if ($valor !== '') {
                $this->model->agregarMaestro($tabla, $campo, $valor);
                echo "<script>alert('✅ Registro agregado correctamente');</script>";
            } else {
                echo "<script>alert('❌ El valor no puede estar vacío');</script>";
            }
        }
    }

    public function listar($tabla) {
        return $this->model->obtenerMaestro($tabla);
    }
}
?>
