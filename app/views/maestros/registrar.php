<?php
require_once __DIR__ . '/../../controllers/MaestroController.php';
$controller = new MaestroController();
$controller->registrar();

// Tablas disponibles
$tablas = [
    'tipo_producto' => 'descripcion',
    'colores' => 'descripcion',
    'tallas' => 'descripcion',
    'generos' => 'descripcion'
];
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

    <form method="POST">
        <label>Selecciona catálogo:</label>
        <select name="tabla" required>
            <?php foreach ($tablas as $tabla => $campo): ?>
                <option value="<?= $tabla ?>"><?= ucfirst($tabla) ?></option>
            <?php endforeach; ?>
        </select>

        <input type="hidden" name="campo" value="descripcion">

        <label>Nuevo valor:</label>
        <input type="text" name="valor" required>

        <button type="submit">Agregar</button>
    </form>

    <h2>Datos actuales</h2>
    <?php foreach ($tablas as $tabla => $campo): ?>
        <h3><?= ucfirst($tabla) ?></h3>
        <ul>
            <?php foreach ($controller->listar($tabla) as $item): ?>
                <li><?= htmlspecialchars($item[$campo]) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endforeach; ?>
</body>
</html>
