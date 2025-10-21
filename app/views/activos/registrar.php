<?php
require_once __DIR__ . '/../../controllers/ActivoController.php';
$controller = new ActivoController();
$controller->registrar();
$activos = $controller->listar();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Activos</title>
    <link rel="stylesheet" href="../../public/css/style.css">
</head>
<body>
    <h1>Registro de Activos</h1>

    <form method="POST">
        <label>Nombre del activo:</label>
        <input type="text" name="nombre_activo" required><br>

        <label>Categoría:</label>
        <input type="text" name="categoria" placeholder="Ejemplo: Computadora, Impresora..." required><br>

        <label>Estado operativo:</label>
        <select name="estado_operativo" required>
            <option value="Operativo">Operativo</option>
            <option value="Mantenimiento">Mantenimiento</option>
            <option value="Inactivo">Inactivo</option>
        </select><br>

        <label>Ubicación:</label>
        <input type="text" name="ubicacion" placeholder="Ejemplo: Oficina principal" required><br>

        <label>Cantidad:</label>
        <input type="number" name="cantidad" min="1" value="1" required><br>

        <button type="submit">Registrar Activo</button>
    </form>

    <h2>Listado de Activos</h2>
    <table border="1">
        <tr>
            <th>ID</th><th>Nombre</th><th>Categoría</th><th>Estado</th><th>Ubicación</th><th>Cantidad</th><th>Responsable</th>
        </tr>
        <?php foreach ($activos as $a): ?>
        <tr>
            <td><?= $a['id_activo'] ?></td>
            <td><?= htmlspecialchars($a['nombre_activo']) ?></td>
            <td><?= htmlspecialchars($a['categoria']) ?></td>
            <td><?= htmlspecialchars($a['estado_operativo']) ?></td>
            <td><?= htmlspecialchars($a['ubicacion']) ?></td>
            <td><?= htmlspecialchars($a['cantidad']) ?></td>
            <td><?= htmlspecialchars($a['responsable']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
