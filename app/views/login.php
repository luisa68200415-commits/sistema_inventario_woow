<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../controllers/UsuarioController.php';
$controller = new UsuarioController();

// Procesar solo en POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->login();
}

// Valor previo para el campo correo
$emailValue = htmlspecialchars($_POST['correo'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Iniciar Sesión</title>
  <link rel="stylesheet" href="../../public/css/style.css">
</head>
<body>
  <div class="login-container">
    <h1>Inicio de Sesión</h1>
    <form method="POST" novalidate>
      <?php csrf_field(); ?>
      <label>Correo:</label>
      <input type="email" name="correo" required value="<?= $emailValue ?>"><br>

      <label>Contraseña:</label>
      <input type="password" name="contraseña" required><br>

      <button type="submit" name="login">Iniciar Sesión</button>
    </form>

    <p>¿No tienes cuenta? <a href="auth/register.php">Regístrate aquí</a></p>
  </div>
</body>
</html>
