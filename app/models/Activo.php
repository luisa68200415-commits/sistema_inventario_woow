<?php
require_once __DIR__ . '/../config/Database.php';

/**
 * MODELO: ActivoModel
 * Gestiona los activos físicos de la empresa
 */
class ActivoModel {
    private $pdo;

    public function __construct() {
        // Intentar usar $pdo global (compatibilidad) o el valor devuelto por Database.php
        if (isset($GLOBALS['pdo']) && $GLOBALS['pdo'] instanceof PDO) {
            $this->pdo = $GLOBALS['pdo'];
        } else {
            // Si Database.php retorna el PDO, include devuelve ese valor
            $maybePdo = include_once __DIR__ . '/../config/Database.php';
            if ($maybePdo instanceof PDO) {
                $this->pdo = $maybePdo;
            } else {
                // Como último recurso, buscar variable $pdo creada por el require original
                if (isset($pdo) && $pdo instanceof PDO) {
                    $this->pdo = $pdo;
                } else {
                    throw new RuntimeException('No se pudo inicializar la conexión a la base de datos (PDO).');
                }
            }
        }
    }

    // Registrar un nuevo activo
    public function registrarActivo(array $data): bool {
        $sql = "INSERT INTO activos 
                (nombre_activo, categoria, estado_operativo, ubicacion, cantidad, id_usuario_responsable)
                VALUES (:nombre_activo, :categoria, :estado_operativo, :ubicacion, :cantidad, :id_usuario_responsable)";
        try {
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute($data);
        } catch (PDOException $e) {
            error_log('ActivoModel::registrarActivo error: ' . $e->getMessage());
            return false;
        }
    }

    // Listar todos los activos
    public function obtenerActivos(): array {
        // Se utiliza LEFT JOIN y se intenta cubrir nombres de columna comunes en la tabla usuarios
        $sql = "SELECT a.*,
                       COALESCE(u.nombre, u.nombre_usuario, u.usuario, '') AS responsable
                FROM activos a
                LEFT JOIN usuarios u ON (a.id_usuario_responsable = COALESCE(u.id_usuario, u.id))
                ORDER BY a.id_activo DESC";
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (PDOException $e) {
            error_log('ActivoModel::obtenerActivos error: ' . $e->getMessage());
            return [];
        }
    }
}
?>
