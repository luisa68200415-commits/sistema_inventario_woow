<?php
require_once __DIR__ . '/../controllers/UsuarioController.php';
$controller = new UsuarioController();
$controller->login();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Iniciar Sesión</title>
  <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
  <div class="login-container">
    <h1>Inicio de Sesión</h1>
    <form method="POST">
      <label>Correo:</label>
      <input type="email" name="correo" required><br>
      <label>Contraseña:</label>
      <input type="password" name="contraseña" required><br>
      <button type="submit" name="login">Iniciar Sesión</button>
    </form>

    <p>¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
  </div>
</body>
</html>
