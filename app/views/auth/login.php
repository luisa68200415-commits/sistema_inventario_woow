<?php
// Inicia o reanuda la sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Si ya hay sesión activa, redirige al panel principal
if (isset($_SESSION['usuario']) || isset($_SESSION['usuario_id'])) {
    header('Location: ../../index.php');
    exit;
}

$error = '';
$mensaje = $mensaje ?? '';

// Procesar envío del formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
    $password = (string) ($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $error = 'Completa email y contraseña.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Email inválido.';
    } else {
        // Cargar modelo y validar credenciales
        require_once __DIR__ . '/../../models/UsuarioModel.php';
        try {
            $model = new UsuarioModel();
            $user = $model->obtenerPorCorreo($email);

            if ($user && isset($user['contraseña']) && password_verify($password, $user['contraseña'])) {
                session_regenerate_id(true);
                $_SESSION['usuario'] = [
                    'id' => $user['id_usuario'] ?? $user['id'] ?? 0,
                    'nombre' => $user['nombre'] ?? '',
                    'rol' => $user['rol'] ?? ''
                ];
                header('Location: ../../index.php');
                exit;
            } else {
                $error = 'Credenciales incorrectas.';
            }
        } catch (Throwable $e) {
            error_log('Login error: ' . $e->getMessage());
            $error = 'Error en el servidor. Intenta más tarde.';
        }
    }
}

// Valores para mostrar en el formulario
$emailValue = htmlspecialchars($email ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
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
        <?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
      </div>
    <?php endif; ?>

    <?php if (!empty($mensaje)): ?>
      <div style="color:green; margin-bottom:10px; font-weight:bold;">
        <?= htmlspecialchars($mensaje, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
      </div>
    <?php endif; ?>

    <!-- FORMULARIO FUNCIONAL (autoprocesado) -->
    <form class="login-form" action="" method="POST">
      <div class="input-group">
        <label for="email">Usuario (correo)</label>
        <input type="email" id="email" name="email" placeholder="Ingresa tu correo" required value="<?= $emailValue ?>">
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
        <a href="register.php" class="forgot-password">¿No tienes cuenta? Regístrate</a><br>
        <a href="#" class="forgot-password">¿Olvidaste tu contraseña?</a>
      </div>
    </form>
  </div>

  <script defer src="../../public/js/script.js"></script>
</body>
</html>
