<?php
require_once __DIR__ . '/../../core/helpers.php';
require_once __DIR__ . '/../../controllers/MaestroController.php';
$controller = new MaestroController();

// Procesar solo en POST (el controlador ya ignora si no es POST, pero lo hacemos explícito)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->registrar();
}

// Tablas disponibles — debe coincidir con las tablas permitidas en MaestroController / MaestroModel
$tablas = [
    'categorias' => 'descripcion',
    'estados_operativos' => 'descripcion',
    'ubicaciones' => 'descripcion',
    'marcas' => 'descripcion',
    'tipos' => 'descripcion'
];

// Valor seleccionado por defecto (preservar selección tras submit)
$selectedTabla = isset($_POST['tabla']) && array_key_exists($_POST['tabla'], $tablas) ? $_POST['tabla'] : array_key_first($tablas);
$campo = $tablas[$selectedTabla];
$valorPost = trim((string)($_POST['valor'] ?? ''));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogos Maestros</title>
    <link rel="stylesheet" href="../../public/css/style.css">
</head>
<body>
    <h1>Gestión de Catálogos Maestros</h1>

    <form method="POST" action="">
        <?php csrf_field(); ?>
        <label for="tabla">Selecciona catálogo:</label>
        <select id="tabla" name="tabla" required>
            <?php foreach ($tablas as $tabla => $campoName): ?>
                <option value="<?= e($tabla) ?>" <?= $tabla === $selectedTabla ? 'selected' : '' ?>>
                    <?= e(ucfirst(str_replace('_', ' ', $tabla))) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <input type="hidden" name="campo" value="descripcion">

        <label for="valor">Nuevo valor:</label>
        <input id="valor" type="text" name="valor" required value="<?= e($valorPost) ?>">

        <button type="submit">Agregar</button>
    </form>

    <h2>Datos actuales</h2>
    <?php foreach ($tablas as $tabla => $campoName): ?>
        <section>
            <h3><?= e(ucfirst(str_replace('_', ' ', $tabla))) ?></h3>
            <ul>
                <?php
                $items = [];
                try {
                    $items = $controller->listar($tabla);
                } catch (Throwable $e) {
                    error_log('View maestros/registrar listar error: ' . $e->getMessage());
                }
                if (empty($items)): ?>
                    <li><em>No hay registros.</em></li>
                <?php else: ?>
                    <?php foreach ($items as $item): ?>
                        <li>
                            <?= e($item[$campoName] ?? array_values($item)[0] ?? '') ?>
                        </li>
                    <?php endforeach; ?>
                <?php endif; ?>
            </ul>
        </section>
    <?php endforeach; ?>
</body>
</html>
