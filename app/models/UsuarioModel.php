<?php
require_once __DIR__ . '/../config/config.php';

/**
 * MODELO: UsuarioModel
 * Gestiona registro, login y validaciones de usuarios
 */
class UsuarioModel {

    // Registrar nuevo usuario
    public function registrar($data) {
        global $pdo;
        $sql = "INSERT INTO usuarios (nombre, apellido, correo, contraseña, rol)
                VALUES (:nombre, :apellido, :correo, :contraseña, :rol)";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute($data);
    }

    // Obtener usuario por correo
    public function obtenerPorCorreo($correo) {
        global $pdo;
        $sql = "SELECT * FROM usuarios WHERE correo = :correo";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':correo' => $correo]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
