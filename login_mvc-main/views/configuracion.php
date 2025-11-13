<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['user_id'])) { 
    header('Location: ../index.php?action=login'); 
    exit; 
}

require __DIR__ . '/header.php';
?>
<div class="dashboard-container">
    <h2>⚙️ Configuración</h2>
    <p>Aquí podrás personalizar tu cuenta y ajustar opciones del sistema.</p>

    <ul>
        <li>Cambiar contraseña (futuro)</li>
        <li>Modificar correo (futuro)</li>
        <li>Opciones de notificación (futuro)</li>
    </ul>

    <p><a href="../index.php?action=dashboard">← Volver al panel</a></p>
</div>
<?php require __DIR__ . '/footer.php'; ?>
