<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Login</title>
  <link rel="stylesheet" href="assets/css/styles.css?v=<?php echo time(); ?>">

</head>
<body class="auth-bg">
  <div class="page-center">
    <main class="auth-card">
      <div class="auth-brand">
        <div class="logo">PM</div>
        <h1>Iniciar sesión</h1>
        <p class="auth-sub">Ingresa con tu cuenta para continuar</p>
      </div>

      <!-- Mensajes flash (éxito / error) -->
      <?php if (!empty($_SESSION['flash_message'])): ?>
        <div class="alert <?= htmlspecialchars($_SESSION['flash_message']['type']) ?>">
          <?= htmlspecialchars($_SESSION['flash_message']['text']) ?>
        </div>
        <?php unset($_SESSION['flash_message']); ?>
      <?php endif; ?>

      <!-- Mensaje de error tradicional (por si el controlador lo usa) -->
      <?php if (!empty($error)): ?>
        <div class="alert error"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form action="index.php?action=login" method="post" autocomplete="off" novalidate>
        <label for="username">Usuario</label>
        <input
          id="username"
          type="text"
          name="username"
          placeholder="Usuario"
          autocomplete="off"
          value=""
          required
          readonly
        >

        <label for="password">Contraseña</label>
        <input
          id="password"
          type="password"
          name="password"
          placeholder="••••••••"
          autocomplete="off"
          value=""
          required
          readonly
        >

        <button type="submit" class="btn primary">Entrar</button>
      </form>

      <p class="auth-footer">
        ¿No tienes cuenta?
        <a href="index.php?action=register">Crear cuenta</a>
      </p>
    </main>
  </div>

  <!-- Evitar autocompletado agresivo del navegador:
       1) dejamos los inputs readonly para que no los rellene
       2) al cargar la página los habilitamos y limpiamos -->
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const u = document.getElementById('username');
      const p = document.getElementById('password');
      if (u) { u.readOnly = false; u.value = ''; }
      if (p) { p.readOnly = false; p.value = ''; }
    });
  </script>
</body>
</html>
