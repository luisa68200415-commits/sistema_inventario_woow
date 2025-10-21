<?php
require_once __DIR__ . '/../../controllers/ProductoController.php';
$controller = new ProductoController();
$controller->registrar();
$productos = $controller->listar();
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

    <form method="POST">
        <label>Nombre:</label>
        <input type="text" name="nombre" required><br>

        <label>Tipo de Producto:</label>
        <select name="id_tipo_producto" required>
            <option value="1">Playera</option>
            <option value="2">Vinilo</option>
            <option value="3">Lona</option>
        </select><br>

        <label>Color:</label>
        <select name="id_color">
            <option value="1">Blanco</option>
            <option value="2">Negro</option>
            <option value="3">Rojo</option>
        </select><br>

        <label>Talla:</label>
        <select name="id_talla">
            <option value="">N/A</option>
            <option value="1">S</option>
            <option value="2">M</option>
            <option value="3">L</option>
        </select><br>

        <label>Género:</label>
        <select name="id_genero">
            <option value="">N/A</option>
            <option value="1">Dama</option>
            <option value="2">Caballero</option>
            <option value="3">Unisex</option>
        </select><br>

        <label>Unidad de medida:</label>
        <input type="text" name="unidad_medida" placeholder="pieza, m, m2..." required><br>

        <label>Precio unitario:</label>
        <input type="number" step="0.01" name="precio_unitario" required><br>

        <label>Stock:</label>
        <input type="number" step="0.01" name="stock" required><br>

        <button type="submit">Registrar producto</button>
    </form>

    <h2>Listado de productos</h2>
    <table border="1">
        <tr>
            <th>ID</th><th>Nombre</th><th>Tipo</th><th>Color</th><th>Talla</th><th>Género</th><th>Precio</th><th>Stock</th>
        </tr>
        <?php foreach ($productos as $p): ?>
        <tr>
            <td><?= $p['id_producto'] ?></td>
            <td><?= htmlspecialchars($p['nombre']) ?></td>
            <td><?= htmlspecialchars($p['tipo_producto']) ?></td>
            <td><?= htmlspecialchars($p['color']) ?></td>
            <td><?= htmlspecialchars($p['talla']) ?></td>
            <td><?= htmlspecialchars($p['genero']) ?></td>
            <td><?= htmlspecialchars($p['precio_unitario']) ?></td>
            <td><?= htmlspecialchars($p['stock']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
