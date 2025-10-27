<?php
/**
 * Configuración de conexión a PostgreSQL usando PDO.
 * Intenta cargar .env mediante vlucas/phpdotenv si está disponible.
 * Devuelve siempre el objeto PDO y lo guarda en $GLOBALS['pdo'] para compatibilidad.
 */

if (file_exists(__DIR__ . '/../../vendor/autoload.php')) {
    require_once __DIR__ . '/../../vendor/autoload.php';
}

if (class_exists('\Dotenv\Dotenv')) {
    try {
        $dotEnv = \Dotenv\Dotenv::createImmutable(dirname(__DIR__, 1));
        $dotEnv->safeLoad();
    } catch (Throwable $e) {
        // No fatal: seguimos usando getenv/$_ENV
        error_log('Dotenv load warning: ' . $e->getMessage());
    }
}

$host = getenv('DB_HOST') ?: ($_ENV['DB_HOST'] ?? 'localhost');
$port = getenv('DB_PORT') ?: ($_ENV['DB_PORT'] ?? '5432');
$dbname = getenv('DB_NAME') ?: ($_ENV['DB_NAME'] ?? 'sistema_inventario_woow');
$user = getenv('DB_USER') ?: ($_ENV['DB_USER'] ?? 'postgres');
$password = getenv('DB_PASS') ?: ($_ENV['DB_PASS'] ?? null);
$dsn = "pgsql:host={$host};port={$port};dbname={$dbname}";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_EMULATE_PREPARES => false,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $password, $options);
    $pdo->exec("SET client_encoding TO 'UTF8'");

    // Guardar en global para compatibilidad con modelos existentes
    $GLOBALS['pdo'] = $pdo;
} catch (PDOException $e) {
    error_log('DB connection error: ' . $e->getMessage());
    if (php_sapi_name() === 'cli') {
        fwrite(STDERR, "❌ Error al conectar a la base de datos. Verifica el log.\n");
    } else {
        http_response_code(500);
        echo "❌ Error al conectar a la base de datos.";
    }
    exit;
}

return $pdo;
?>