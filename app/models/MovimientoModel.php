<?php
require_once __DIR__ . '/../config/config.php';

/**
 * MODELO: MovimientoModel
 * Maneja entradas y salidas de inventario
 */
class MovimientoModel {

    // Registrar un movimiento
    public function registrarMovimiento($data) {
        global $pdo;
        $pdo->beginTransaction();
        try {
            $sql = "INSERT INTO movimientos_inventario 
                    (id_usuario, id_producto, tipo_movimiento, cantidad)
                    VALUES (:id_usuario, :id_producto, :tipo_movimiento, :cantidad)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($data);

            // Actualizar stock
            if ($data[':tipo_movimiento'] === 'salida') {
                $pdo->exec("UPDATE productos SET stock = stock - {$data[':cantidad']} WHERE id_producto = {$data[':id_producto']}");
            } else {
                $pdo->exec("UPDATE productos SET stock = stock + {$data[':cantidad']} WHERE id_producto = {$data[':id_producto']}");
            }

            $pdo->commit();
            return true;
        } catch (Exception $e) {
            $pdo->rollBack();
            return false;
        }
    }

    // Consultar movimientos
    public function obtenerMovimientos() {
        global $pdo;
        $sql = "SELECT m.*, p.nombre AS producto, u.nombre AS usuario
                FROM movimientos_inventario m
                LEFT JOIN productos p ON m.id_producto = p.id_producto
                LEFT JOIN usuarios u ON m.id_usuario = u.id_usuario
                ORDER BY m.id_movimiento DESC";
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
