<?php
session_start();

/**
 * Autocargador PSR-4 muy simple:
 * Convierte el namespace en ruta relativa al proyecto.
 *   Controllers\UserController -> controllers/UserController.php
 *   Models\Database            -> models/Database.php
 */
spl_autoload_register(function ($class) {
    $baseDir = __DIR__ . DIRECTORY_SEPARATOR;
    $file = $baseDir . str_replace('\\', DIRECTORY_SEPARATOR, $class) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

// Controladores
use Controllers\UserController;
use Controllers\QuizController;

$userController = new UserController();
$action = $_GET['action'] ?? 'login';

switch ($action) {
    // -------- AUTH / DASHBOARD --------
    case 'register':
        $userController->register();
        break;

    case 'login':
        $userController->login();
        break;

    case 'dashboard':
        $userController->dashboard();
        break;

    case 'logout':
        $userController->logout();
        break;

    // -------- VISTAS SIMPLES (con sesión) --------
    case 'perfil':
        if (empty($_SESSION['user_id'])) { header('Location: index.php?action=login'); exit; }
        require __DIR__ . '/views/perfil.php';
        break;

    case 'configuracion':         // usa este nombre en tus links
    case 'config':                // alias por si lo usaste así en algún lado
        if (empty($_SESSION['user_id'])) { header('Location: index.php?action=login'); exit; }
        require __DIR__ . '/views/configuracion.php';
        break;

    // -------- QUIZ --------
    case 'play':
        (new QuizController())->play();
        break;

    case 'answer':
        (new QuizController())->answer();
        break;

    case 'result':
        (new QuizController())->result();
        break;

    case 'restart':
        // Reinicia SOLO las variables del quiz y vuelve a jugar
        unset(
            $_SESSION['quiz_total'],
            $_SESSION['quiz_count'],
            $_SESSION['quiz_score'],
            $_SESSION['lives'],
            $_SESSION['ended_by']
        );
        header('Location: index.php?action=play');
        exit;

    // -------- DEFAULT --------
    default:
        $userController->login();
        break;
}
