<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Crear cuenta</title>
  <link rel="stylesheet" href="assets/css/styles.css?v=<?php echo time(); ?>">

</head>
<body class="auth-bg">
  <div class="page-center">
    <main class="auth-card">
      <div class="auth-brand">
        <div class="logo">PM</div>
        <h1>Crear cuenta</h1>
        <p class="auth-sub">Regístrate para comenzar</p>
      </div>

      <!-- Mensajes flash de éxito (si venimos de otra acción) -->
      <?php if (!empty($_SESSION['flash_message'])): ?>
        <div class="alert <?= htmlspecialchars($_SESSION['flash_message']['type']) ?>">
          <?= htmlspecialchars($_SESSION['flash_message']['text']) ?>
        </div>
        <?php unset($_SESSION['flash_message']); ?>
      <?php endif; ?>

      <!-- Mensaje de validación local -->
      <?php if (!empty($message)): ?>
        <div class="alert error"><?= htmlspecialchars($message) ?></div>
      <?php endif; ?>

      <form action="index.php?action=register" method="post" autocomplete="off">
        <label for="username">Usuario</label>
        <input
          id="username"
          type="text"
          name="username"
          placeholder="Usuario"
          value="<?= isset($old['username']) ? htmlspecialchars($old['username']) : '' ?>"
          required
          minlength="3"
          autocomplete="off"
        >

        <label for="email">Email</label>
        <input
          id="email"
          type="email"
          name="email"
          placeholder="Email"
          value="<?= isset($old['email']) ? htmlspecialchars($old['email']) : '' ?>"
          required
          autocomplete="off"
        >

        <label for="password">Contraseña</label>
        <input
          id="password"
          type="password"
          name="password"
          placeholder="••••••••"
          required
          minlength="6"
          autocomplete="new-password"
        >

        <button type="submit" class="btn primary">Registrarme</button>
      </form>

      <p class="auth-footer">
        ¿Ya tienes cuenta? <a href="index.php?action=login">Inicia sesión</a>
      </p>
    </main>
  </div>
</body>
</html>
