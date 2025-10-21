<?php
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
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                ':nombre' => $_POST['nombre'],
                ':id_tipo_producto' => $_POST['id_tipo_producto'],
                ':id_color' => $_POST['id_color'],
                ':id_talla' => $_POST['id_talla'] ?? null,
                ':id_genero' => $_POST['id_genero'] ?? null,
                ':unidad_medida' => $_POST['unidad_medida'],
                ':precio_unitario' => $_POST['precio_unitario'],
                ':stock' => $_POST['stock']
            ];

            if ($this->model->registrarProducto($data)) {
                echo "<script>alert('Producto registrado exitosamente');</script>";
            } else {
                echo "<script>alert('Error al registrar el producto');</script>";
            }
        }
    }

    public function listar() {
        return $this->model->obtenerProductos();
    }
}
?>
