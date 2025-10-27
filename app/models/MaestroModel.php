<?php
require_once __DIR__ . '/../config/Database.php';

/**
 * MODELO: MaestroModel
 * Control de catálogos maestros (tipos, colores, tallas, géneros)
 */
class MaestroModel {
    private $pdo;
    private $allowedTables = [
        'categorias',
        'estados_operativos',
        'ubicaciones',
        'marcas',
        'tipos'
    ];

    public function __construct() {
        if (isset($GLOBALS['pdo']) && $GLOBALS['pdo'] instanceof PDO) {
            $this->pdo = $GLOBALS['pdo'];
            return;
        }

        // Intentar obtener PDO del fichero de configuración (Database.php devuelve el objeto PDO)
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

    private function isValidIdentifier(string $ident): bool {
        return (bool) preg_match('/^[a-zA-Z0-9_]+$/', $ident);
    }

    // Obtener todos los registros de una tabla maestra
    public function obtenerMaestro(string $tabla): array {
        if (!$this->isValidIdentifier($tabla) || !in_array($tabla, $this->allowedTables, true)) {
            return [];
        }

        try {
            // No se pueden parametrizar nombres de tabla, por eso validamos/whitelist
            $sql = "SELECT * FROM {$tabla} ORDER BY 1 ASC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (PDOException $e) {
            error_log('MaestroModel::obtenerMaestro error: ' . $e->getMessage());
            return [];
        }
    }

    // Agregar un nuevo registro a una tabla maestra
    public function agregarMaestro(string $tabla, string $campo, string $valor): bool {
        if (
            !$this->isValidIdentifier($tabla) ||
            !$this->isValidIdentifier($campo) ||
            !in_array($tabla, $this->allowedTables, true)
        ) {
            return false;
        }

        try {
            // Campo también validado; usamos prepared statement para el valor
            $sql = "INSERT INTO {$tabla} ({$campo}) VALUES (:valor)";
            $stmt = $this->pdo->prepare($sql);
            return (bool) $stmt->execute([':valor' => $valor]);
        } catch (PDOException $e) {
            error_log('MaestroModel::agregarMaestro error: ' . $e->getMessage());
            return false;
        }
    }
}
?>
