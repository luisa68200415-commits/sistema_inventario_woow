<?php
require_once __DIR__ . '/../config/Database.php';

/**
 * MODELO: UsuarioModel
 * Gestiona registro, login y validaciones de usuarios
 */
class UsuarioModel {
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

    // Registrar nuevo usuario
    public function registrar(array $data): bool {
        try {
            $sql = "INSERT INTO usuarios (nombre, apellido, correo, contraseña, rol)
                    VALUES (:nombre, :apellido, :correo, :contraseña, :rol)";
            $stmt = $this->pdo->prepare($sql);

            $params = [
                ':nombre' => $data[':nombre'] ?? $data['nombre'] ?? null,
                ':apellido' => $data[':apellido'] ?? $data['apellido'] ?? null,
                ':correo' => $data[':correo'] ?? $data['correo'] ?? null,
                ':contraseña' => $data[':contraseña'] ?? $data['contraseña'] ?? null,
                ':rol' => $data[':rol'] ?? $data['rol'] ?? 'empleado'
            ];

            return (bool) $stmt->execute($params);
        } catch (PDOException $e) {
            error_log('UsuarioModel::registrar error: ' . $e->getMessage());
            return false;
        }
    }

    // Obtener usuario por correo
    public function obtenerPorCorreo(string $correo): array {
        try {
            $sql = "SELECT * FROM usuarios WHERE correo = :correo LIMIT 1";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':correo' => $correo]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row ?: [];
        } catch (PDOException $e) {
            error_log('UsuarioModel::obtenerPorCorreo error: ' . $e->getMessage());
            return [];
        }
    }
}
?>
