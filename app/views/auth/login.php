<?php
// Inicia o reanuda la sesión
session_start();

// Si ya hay sesión activa, redirige al panel principal
if (isset($_SESSION['usuario_id'])) {
    header('Location: ../productos/index.php');
    exit;
}

// Si viene de AuthController con error o mensaje
$error = $error ?? '';
$mensaje = $mensaje ?? '';
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Inicio de Sesión</title>
  <link rel="stylesheet" href="../../public/css/style.css">
</head>
<body>
  <div class="login-container">
    <div class="logo-container">
      <img src="../../public/assets/logo.png" alt="Logo Woow" class="logo-image">
    </div>

    <!-- Mostrar mensajes dinámicos -->
    <?php if (!empty($error)): ?>
      <div style="color:red; margin-bottom:10px; font-weight:bold;">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <?php if (!empty($mensaje)): ?>
      <div style="color:green; margin-bottom:10px; font-weight:bold;">
        <?= htmlspecialchars($mensaje) ?>
      </div>
    <?php endif; ?>

    <!-- FORMULARIO FUNCIONAL -->
    <form class="login-form" action="../../app/controllers/AuthController.php?action=login" method="POST">
      <div class="input-group">
        <label for="email">Usuario (correo)</label>
        <input type="email" id="email" name="email" placeholder="Ingresa tu correo" required>
      </div>

      <div class="input-group">
        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" placeholder="Ingresa tu contraseña" required>
      </div>

      <div class="captcha-group">
        <label>Captcha</label>
        <div class="captcha-box">
          <p>Escribe el texto de la imagen</p>
        </div>
        <input type="text" id="captcha" name="captcha" required>
      </div>

      <button type="submit" class="login-button">Iniciar Sesión</button>

      <div class="links-group">
        <a href="../auth/register.php" class="forgot-password">¿No tienes cuenta? Regístrate</a><br>
        <a href="#" class="forgot-password">¿Olvidaste tu contraseña?</a>
      </div>
    </form>
  </div>

  <script defer src="../../public/js/script.js"></script>
</body>
</html>
