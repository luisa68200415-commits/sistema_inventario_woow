<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../core/helpers.php';
require_once __DIR__ . '/../../controllers/ProductoController.php';
$controller = new ProductoController();

// Procesar solo en POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->registrar();
}

$productos = $controller->listar();

// Valores previos para mantener el formulario después de submit
$old = function ($key, $default = '') {
    return htmlspecialchars($_POST[$key] ?? $default, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Productos</title>
    <link rel="stylesheet" href="../../public/css/style.css">
</head>
<body>
    <h1>Registro de Productos</h1>

    <form method="POST" action="">
        <?php csrf_field(); ?>
        <label>Nombre:</label>
        <input type="text" name="nombre" required value="<?= $old('nombre') ?>"><br>

        <label>Tipo de Producto:</label>
        <select name="id_tipo_producto" required>
            <option value="1" <?= (($_POST['id_tipo_producto'] ?? '') === '1') ? 'selected' : '' ?>>Playera</option>
            <option value="2" <?= (($_POST['id_tipo_producto'] ?? '') === '2') ? 'selected' : '' ?>>Vinilo</option>
            <option value="3" <?= (($_POST['id_tipo_producto'] ?? '') === '3') ? 'selected' : '' ?>>Lona</option>
        </select><br>

        <label>Color:</label>
        <select name="id_color">
            <option value="1" <?= (($_POST['id_color'] ?? '') === '1') ? 'selected' : '' ?>>Blanco</option>
            <option value="2" <?= (($_POST['id_color'] ?? '') === '2') ? 'selected' : '' ?>>Negro</option>
            <option value="3" <?= (($_POST['id_color'] ?? '') === '3') ? 'selected' : '' ?>>Rojo</option>
        </select><br>

        <label>Talla:</label>
        <select name="id_talla">
            <option value="" <?= (empty($_POST['id_talla']) ? 'selected' : '') ?>>N/A</option>
            <option value="1" <?= (($_POST['id_talla'] ?? '') === '1') ? 'selected' : '' ?>>S</option>
            <option value="2" <?= (($_POST['id_talla'] ?? '') === '2') ? 'selected' : '' ?>>M</option>
            <option value="3" <?= (($_POST['id_talla'] ?? '') === '3') ? 'selected' : '' ?>>L</option>
        </select><br>

        <label>Género:</label>
        <select name="id_genero">
            <option value="" <?= (empty($_POST['id_genero']) ? 'selected' : '') ?>>N/A</option>
            <option value="1" <?= (($_POST['id_genero'] ?? '') === '1') ? 'selected' : '' ?>>Dama</option>
            <option value="2" <?= (($_POST['id_genero'] ?? '') === '2') ? 'selected' : '' ?>>Caballero</option>
            <option value="3" <?= (($_POST['id_genero'] ?? '') === '3') ? 'selected' : '' ?>>Unisex</option>
        </select><br>

        <label>Unidad de medida:</label>
        <input type="text" name="unidad_medida" placeholder="pieza, m, m2..." required value="<?= $old('unidad_medida') ?>"><br>

        <label>Precio unitario:</label>
        <input type="number" step="0.01" min="0" name="precio_unitario" required value="<?= $old('precio_unitario', '0.00') ?>"><br>

        <label>Stock:</label>
        <input type="number" step="1" min="0" name="stock" required value="<?= $old('stock', '0') ?>"><br>

        <button type="submit">Registrar producto</button>
    </form>

    <h2>Listado de productos</h2>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th><th>Nombre</th><th>Tipo</th><th>Color</th><th>Talla</th><th>Género</th><th>Precio</th><th>Stock</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($productos)): ?>
            <tr><td colspan="8"><em>No hay productos registrados.</em></td></tr>
        <?php else: ?>
            <?php foreach ($productos as $p): ?>
            <tr>
                <td><?= e($p['id_producto'] ?? $p['id'] ?? '') ?></td>
                <td><?= e($p['nombre'] ?? '') ?></td>
                <td><?= e($p['tipo_producto'] ?? $p['tipo'] ?? '') ?></td>
                <td><?= e($p['color'] ?? '') ?></td>
                <td><?= e($p['talla'] ?? '') ?></td>
                <td><?= e($p['genero'] ?? '') ?></td>
                <td><?= e((string)($p['precio_unitario'] ?? '0.00')) ?></td>
                <td><?= e((string)($p['stock'] ?? '0')) ?></td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
