<?php
require_once __DIR__ . '/../config/Database.php';

/**
 * MODELO: MovimientoModel
 * Maneja entradas y salidas de inventario
 */
class MovimientoModel {
    private $pdo;

    public function __construct() {
        if (isset($GLOBALS['pdo']) && $GLOBALS['pdo'] instanceof PDO) {
            $this->pdo = $GLOBALS['pdo'];
            return;
        }

        $maybePdo = include_once __DIR__ . '/../config/Database.php';
        if ($maybePdo instanceof PDO) {
            $this->pdo = $maybePdo;
            return;
        }

        if (isset($pdo) && $pdo instanceof PDO) {
            $this->pdo = $pdo;
            return;
        }

        throw new RuntimeException('No se pudo inicializar la conexión a la base de datos (PDO).');
    }

    // Registrar un movimiento
    public function registrarMovimiento(array $data): bool {
        // Validar entrada
        $idProducto = isset($data[':id_producto']) ? (int) $data[':id_producto'] : 0;
        $cantidad = isset($data[':cantidad']) ? (int) $data[':cantidad'] : 0;
        $tipo = isset($data[':tipo_movimiento']) ? (string) $data[':tipo_movimiento'] : '';

        if ($idProducto < 1 || $cantidad < 1 || !in_array($tipo, ['entrada', 'salida'], true)) {
            return false;
        }

        try {
            $this->pdo->beginTransaction();

            // Bloquear fila del producto para evitar condiciones de carrera
            $select = $this->pdo->prepare("SELECT stock FROM productos WHERE id_producto = :id_producto FOR UPDATE");
            $select->execute([':id_producto' => $idProducto]);
            $row = $select->fetch(PDO::FETCH_ASSOC);

            if (!$row) {
                $this->pdo->rollBack();
                return false; // producto no existe
            }

            $currentStock = (int) $row['stock'];
            $newStock = $tipo === 'entrada' ? $currentStock + $cantidad : $currentStock - $cantidad;

            if ($newStock < 0) {
                // No permitir stock negativo
                $this->pdo->rollBack();
                return false;
            }

            // Insertar movimiento
            $insertSql = "INSERT INTO movimientos_inventario (id_usuario, id_producto, tipo_movimiento, cantidad)
                          VALUES (:id_usuario, :id_producto, :tipo_movimiento, :cantidad)";
            $insertStmt = $this->pdo->prepare($insertSql);
            $insertStmt->execute([
                ':id_usuario' => $data[':id_usuario'] ?? null,
                ':id_producto' => $idProducto,
                ':tipo_movimiento' => $tipo,
                ':cantidad' => $cantidad
            ]);

            // Actualizar stock usando prepared statement
            $updateSql = "UPDATE productos SET stock = :stock WHERE id_producto = :id_producto";
            $updateStmt = $this->pdo->prepare($updateSql);
            $updateStmt->execute([
                ':stock' => $newStock,
                ':id_producto' => $idProducto
            ]);

            $this->pdo->commit();
            return true;
        } catch (PDOException $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            error_log('MovimientoModel::registrarMovimiento error: ' . $e->getMessage());
            return false;
        }
    }

    // Consultar movimientos
    public function obtenerMovimientos(): array {
        try {
            $sql = "SELECT m.*, p.nombre AS producto, u.nombre AS usuario
                    FROM movimientos_inventario m
                    LEFT JOIN productos p ON m.id_producto = p.id_producto
                    LEFT JOIN usuarios u ON m.id_usuario = u.id_usuario
                    ORDER BY m.id_movimiento DESC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (PDOException $e) {
            error_log('MovimientoModel::obtenerMovimientos error: ' . $e->getMessage());
            return [];
        }
    }
}
?>
