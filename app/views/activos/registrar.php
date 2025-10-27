<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../core/helpers.php';
require_once __DIR__ . '/../../controllers/ActivoController.php';
$controller = new ActivoController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->registrar();
}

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

    <form method="post" action="">
        <?php csrf_field(); ?>
        <label>Nombre del activo:</label>
        <input type="text" name="nombre_activo" required
               value="<?= e($_POST['nombre_activo'] ?? '') ?>"><br>

        <label>Categoría:</label>
        <input type="text" name="categoria" placeholder="Ejemplo: Computadora, Impresora..." required
               value="<?= e($_POST['categoria'] ?? '') ?>"><br>

        <label>Estado operativo:</label>
        <select name="estado_operativo" required>
            <?php $sel = $_POST['estado_operativo'] ?? 'Operativo'; ?>
            <option value="Operativo" <?= $sel === 'Operativo' ? 'selected' : '' ?>>Operativo</option>
            <option value="Mantenimiento" <?= $sel === 'Mantenimiento' ? 'selected' : '' ?>>Mantenimiento</option>
            <option value="Inactivo" <?= $sel === 'Inactivo' ? 'selected' : '' ?>>Inactivo</option>
        </select><br>

        <label>Ubicación:</label>
        <input type="text" name="ubicacion" placeholder="Ejemplo: Oficina principal" required
               value="<?= e($_POST['ubicacion'] ?? '') ?>"><br>

        <label>Cantidad:</label>
        <input type="number" name="cantidad" min="0" value="<?= e($_POST['cantidad'] ?? '1') ?>" required><br>

        <button type="submit">Registrar Activo</button>
    </form>

    <h2>Listado de Activos</h2>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th><th>Nombre</th><th>Categoría</th><th>Estado</th><th>Ubicación</th><th>Cantidad</th><th>Responsable</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($activos as $a): ?>
        <tr>
            <td><?= e($a['id_activo'] ?? $a['id'] ?? '') ?></td>
            <td><?= e($a['nombre_activo'] ?? '') ?></td>
            <td><?= e($a['categoria'] ?? '') ?></td>
            <td><?= e($a['estado_operativo'] ?? '') ?></td>
            <td><?= e($a['ubicacion'] ?? '') ?></td>
            <td><?= e((string)($a['cantidad'] ?? '0')) ?></td>
            <td><?= e($a['responsable'] ?? '') ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
