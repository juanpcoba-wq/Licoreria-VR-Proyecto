<?php 
session_start();
$error_message = '';
if (isset($_SESSION['login_error'])) {
    $error_message = $_SESSION['login_error'];
    unset($_SESSION['login_error']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Login</title>

  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
    
</head>
<body>
  <div class="container-auth">
        
    <?php if ($error_message): ?>
        <div style="background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 10px; margin-bottom: 20px; border-radius: 5px; text-align: center;">
            <?= htmlspecialchars($error_message) ?>
        </div>
    <?php endif; ?>
    <div class="auth-card" role="main" aria-labelledby="login-heading">
      <h2 id="login-heading">Inicia sesión</h2>
      <p class="lead">Accede a tu cuenta</p>
      <form action="../auth/login.php" method="POST" id="loginForm" novalidate>
        <div class="form-group">
          <label class="sr-only" for="username">Usuario</label>
          <input type="text" id="username" name="username" placeholder="Usuario" required>
          <div class="error-message"></div>
        </div>
        <div class="form-group">
          <label class="sr-only" for="password">Contraseña</label>
          <div class="pw-row">
            <input type="password" id="password" name="password" placeholder="Contraseña" required>
            <button class="show-password-toggle" data-target="#password" type="button">Mostrar</button>
          </div>
          <div class="error-message"></div>
        </div>
        <div class="form-group">
          <button class="btn btn-block btn-primary" type="submit">Iniciar Sesión</button>
        </div>
      </form>
    </div>
  </div>
</body>
</html>