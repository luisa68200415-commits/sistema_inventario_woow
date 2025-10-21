<?php
/**
 * CONFIGURACIÓN DE CONEXIÓN
 * Conexión segura a PostgreSQL mediante PDO
 */
$host = 'localhost';
$port = '5432';
$dbname = 'sistema_inventario_woow';
$user = 'postgres';
$password = '060804LuLuDi'; 

try {
    $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("SET NAMES 'utf8'");
} catch (PDOException $e) {
    die("❌ Error al conectar a la base de datos: " . $e->getMessage());
}
?>