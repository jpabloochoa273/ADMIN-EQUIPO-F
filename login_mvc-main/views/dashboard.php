<?php $bodyClass = 'dashboard-bg'; require 'header.php'; ?>
<div class="dashboard-container card">

  <h2>Bienvenido, <?php echo htmlspecialchars($username); ?>!</h2>
  <p>Has iniciado sesión correctamente.</p>

  <h3>Información General</h3>
  <p>Aquí puedes acceder a tus datos, ver tus actividades o actualizar tu perfil.</p>

  <ul class="dash-links">
    <li>👤 <a href="index.php?action=perfil">Ver / Editar Perfil</a></li>
    <li>📄 <a href="index.php?action=actividades">Ver Actividades</a></li>
    <li>⚙️ <a href="index.php?action=configuracion">Configuración</a></li>
  </ul>

  <div class="dashboard-widgets">
    <div class="widget">
      <h4>Estado de tu cuenta</h4>
      <p>Tu cuenta está activa y verificada.</p>
    </div>
    <div class="widget">
      <h4>Último acceso</h4>
      <p><?php echo date('d/m/Y H:i'); ?></p>
    </div>
  </div>

  <div class="cta-row">
    <a class="btn primary" href="index.php?action=play">🎮 Jugar</a>
    <a class="btn" href="index.php?action=logout">🔓 Cerrar Sesión</a>
  </div>

</div>
<?php require 'footer.php'; ?>
