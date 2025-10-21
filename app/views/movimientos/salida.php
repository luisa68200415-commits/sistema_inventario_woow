<?php
require_once __DIR__ . '/../../controllers/MovimientoController.php';
require_once __DIR__ . '/../../controllers/ProductoController.php';

$controller = new MovimientoController();
$productosCtrl = new ProductoController();
$controller->registrar();
$movimientos = $controller->listar();
$productos = $productosCtrl->listar();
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

    <form method="POST">
        <label>Producto:</label>
        <select name="id_producto" required>
            <?php foreach ($productos as $p): ?>
                <option value="<?= $p['id_producto'] ?>"><?= $p['nombre'] ?></option>
            <?php endforeach; ?>
        </select>

        <label>Tipo de movimiento:</label>
        <select name="tipo_movimiento">
            <option value="entrada">Entrada</option>
            <option value="salida">Salida</option>
        </select>

        <label>Cantidad:</label>
        <input type="number" name="cantidad" min="1" step="0.01" required>

        <button type="submit">Registrar Movimiento</button>
    </form>

    <h2>Historial de Movimientos</h2>
    <table border="1">
        <tr>
            <th>ID</th><th>Producto</th><th>Tipo</th><th>Cantidad</th><th>Usuario</th><th>Fecha</th>
        </tr>
        <?php foreach ($movimientos as $m): ?>
        <tr>
            <td><?= $m['id_movimiento'] ?></td>
            <td><?= htmlspecialchars($m['producto']) ?></td>
            <td><?= htmlspecialchars($m['tipo_movimiento']) ?></td>
            <td><?= htmlspecialchars($m['cantidad']) ?></td>
            <td><?= htmlspecialchars($m['usuario']) ?></td>
            <td><?= htmlspecialchars($m['fecha_movimiento']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
