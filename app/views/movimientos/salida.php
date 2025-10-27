<?php
require_once __DIR__ . '/../../core/helpers.php';
require_once __DIR__ . '/../../controllers/MovimientoController.php';
require_once __DIR__ . '/../../controllers/ProductoController.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$controller = new MovimientoController();
$productosCtrl = new ProductoController();

// Procesar sólo en POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->registrar();
}

$movimientos = $controller->listar() ?: [];
$productos = $productosCtrl->listar() ?: [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Movimientos de Inventario</title>
    <link rel="stylesheet" href="../../public/css/style.css">
</head>
<body>
    <h1>Entradas y Salidas de Inventario</h1>

    <form method="POST" action="">
        <?php csrf_field(); ?>
        <label for="id_producto">Producto:</label>
        <select id="id_producto" name="id_producto" required>
            <?php if (empty($productos)): ?>
                <option value="0">No hay productos disponibles</option>
            <?php else: ?>
                <?php foreach ($productos as $p): ?>
                    <?php
                        $pid = (int) ($p['id_producto'] ?? $p['id'] ?? 0);
                        $pname = e($p['nombre'] ?? $p['nombre_producto'] ?? '');
                    ?>
                    <option value="<?= $pid ?>"><?= $pname ?></option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>

        <label for="tipo_movimiento">Tipo de movimiento:</label>
        <select id="tipo_movimiento" name="tipo_movimiento" required>
            <option value="entrada">Entrada</option>
            <option value="salida">Salida</option>
        </select>

        <label for="cantidad">Cantidad:</label>
        <input id="cantidad" type="number" name="cantidad" min="1" step="1" required value="<?= e($_POST['cantidad'] ?? '1') ?>">

        <button type="submit">Registrar Movimiento</button>
    </form>

    <h2>Historial de Movimientos</h2>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Producto</th>
                <th>Tipo</th>
                <th>Cantidad</th>
                <th>Usuario</th>
                <th>Fecha</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($movimientos)): ?>
            <tr><td colspan="6"><em>No hay movimientos registrados.</em></td></tr>
        <?php else: ?>
            <?php foreach ($movimientos as $m): ?>
                <tr>
                    <td><?= e($m['id_movimiento'] ?? $m['id'] ?? '') ?></td>
                    <td><?= e($m['producto'] ?? $m['nombre'] ?? '') ?></td>
                    <td><?= e($m['tipo_movimiento'] ?? $m['tipo'] ?? '') ?></td>
                    <td><?= e((string)($m['cantidad'] ?? '0')) ?></td>
                    <td><?= e($m['usuario'] ?? $m['nombre_usuario'] ?? $m['responsable'] ?? '') ?></td>
                    <td><?= e($m['fecha_movimiento'] ?? $m['created_at'] ?? $m['fecha'] ?? '') ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
