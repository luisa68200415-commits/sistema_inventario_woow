<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../controllers/UsuarioController.php';
$controller = new UsuarioController();

// Procesar solo en POST y cuando se envíe el botón 'registrar'
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registrar'])) {
    $controller->registrar();
}

// Helper para repoblar valores del formulario de forma segura
$old = function ($key, $default = '') {
    return htmlspecialchars($_POST[$key] ?? $default, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro de Usuario</title>
  <link rel="stylesheet" href="../../public/css/style.css">
</head>
<body>
  <div class="login-container">
    <h1>Registro</h1>
    <form method="POST" action="">
      <?php csrf_field(); ?>
      <label>Nombre:</label>
      <input type="text" name="nombre" required value="<?= $old('nombre') ?>"><br>

      <label>Apellido:</label>
      <input type="text" name="apellido" required value="<?= $old('apellido') ?>"><br>

      <label>Correo:</label>
      <input type="email" name="correo" required value="<?= $old('correo') ?>"><br>

      <label>Contraseña:</label>
      <input type="password" name="contraseña" required><br>

      <button type="submit" name="registrar">Crear cuenta</button>
    </form>

    <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
  </div>
</body>
</html>
