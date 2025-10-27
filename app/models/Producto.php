<?php
require_once __DIR__ . '/../config/Database.php';

class ProductoModel {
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

    /**
     * Registra un producto nuevo.
     * Espera un array con claves:
     *  :nombre, :id_tipo_producto, :id_color, :id_talla, :id_genero,
     *  :unidad_medida, :precio_unitario, :stock
     */
    public function registrarProducto(array $data): bool {
        $sql = "INSERT INTO productos
                (nombre, id_tipo_producto, id_color, id_talla, id_genero, unidad_medida, precio_unitario, stock)
                VALUES
                (:nombre, :id_tipo_producto, :id_color, :id_talla, :id_genero, :unidad_medida, :precio_unitario, :stock)";
        try {
            $stmt = $this->pdo->prepare($sql);
            return (bool) $stmt->execute([
                ':nombre' => $data[':nombre'] ?? null,
                ':id_tipo_producto' => $data[':id_tipo_producto'] ?? null,
                ':id_color' => $data[':id_color'] ?? null,
                ':id_talla' => $data[':id_talla'] ?? null,
                ':id_genero' => $data[':id_genero'] ?? null,
                ':unidad_medida' => $data[':unidad_medida'] ?? null,
                ':precio_unitario' => $data[':precio_unitario'] ?? 0,
                ':stock' => $data[':stock'] ?? 0
            ]);
        } catch (PDOException $e) {
            error_log('ProductoModel::registrarProducto error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Devuelve todos los productos.
     */
    public function obtenerProductos(): array {
        try {
            $sql = "SELECT p.* FROM productos p ORDER BY p.id_producto DESC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (PDOException $e) {
            error_log('ProductoModel::obtenerProductos error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Devuelve un producto por id (si existe), o array vacío.
     */
    public function obtenerPorId(int $id): array {
        try {
            $sql = "SELECT * FROM productos WHERE id_producto = :id_producto LIMIT 1";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id_producto' => $id]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row ?: [];
        } catch (PDOException $e) {
            error_log('ProductoModel::obtenerPorId error: ' . $e->getMessage());
            return [];
        }
    }
}