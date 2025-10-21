<?php
require_once __DIR__ . '/../config/config.php';

/**
 * MODELO: MaestroModel
 * Control de catálogos maestros (tipos, colores, tallas, géneros)
 */
class MaestroModel {

    // Obtener todos los registros de una tabla maestra
    public function obtenerMaestro($tabla) {
        global $pdo;
        $stmt = $pdo->query("SELECT * FROM $tabla ORDER BY 1 ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Agregar un nuevo registro a una tabla maestra
    public function agregarMaestro($tabla, $campo, $valor) {
        global $pdo;
        $sql = "INSERT INTO $tabla ($campo) VALUES (:valor)";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([':valor' => $valor]);
    }
}
?>
