<?php
require_once __DIR__ . '/../controllers/UsuarioController.php';
$controller = new UsuarioController();
$controller->registrar();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro de Usuario</title>
  <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
  <div class="login-container">
    <h1>Registro</h1>
    <form method="POST">
      <label>Nombre:</label>
      <input type="text" name="nombre" required><br>

      <label>Apellido:</label>
      <input type="text" name="apellido" required><br>

      <label>Correo:</label>
      <input type="email" name="correo" required><br>

      <label>Contraseña:</label>
      <input type="password" name="contraseña" required><br>

      <button type="submit" name="registrar">Crear cuenta</button>
    </form>

    <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
  </div>
</body>
</html>
