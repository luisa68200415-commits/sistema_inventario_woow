<?php
require_once __DIR__ . '/../config/config.php';

/**
 * MODELO: ActivoModel
 * Gestiona los activos físicos de la empresa
 */
class ActivoModel {

    // Registrar un nuevo activo
    public function registrarActivo($data) {
        global $pdo;
        $sql = "INSERT INTO activos 
                (nombre_activo, categoria, estado_operativo, ubicacion, cantidad, id_usuario_responsable)
                VALUES (:nombre_activo, :categoria, :estado_operativo, :ubicacion, :cantidad, :id_usuario_responsable)";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute($data);
    }

    // Listar todos los activos
    public function obtenerActivos() {
        global $pdo;
        $sql = "SELECT a.*, u.nombre AS responsable
                FROM activos a
                LEFT JOIN usuarios u ON a.id_usuario_responsable = u.id_usuario
                ORDER BY a.id_activo DESC";
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
