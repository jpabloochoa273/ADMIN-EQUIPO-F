<?php
namespace Controllers;

use Models\Database;
use Models\User;

class UserController
{
    private \PDO $db;
    private User $userModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        // Conexión
        $this->db = Database::getConnection();              // si tu Database::getConnection es estático
        // $this->db = (new Database())->getConnection();   // usa esta línea si no fuera estático
        $this->userModel = new User($this->db);
    }

    /** Utilidad para mensajes flash */
    private function flash(string $type, string $text): void
    {
        $_SESSION['flash_message'] = ['type' => $type, 'text' => $text];
    }

    /** -------- Registro -------- */
    public function register(): void
    {
        // GET -> solo mostrar el formulario
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $message = '';           // mensaje en la vista (no redirigimos)
            $old     = [];           // valores anteriores
            require __DIR__ . '/../views/register.php';
            return;
        }

        // POST -> validar
        $username = trim((string)($_POST['username'] ?? ''));
        $email    = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        $old = ['username' => $username, 'email' => $email];

        // Validaciones básicas
        if (mb_strlen($username) < 3) {
            $message = 'El usuario debe tener al menos 3 caracteres.';
            require __DIR__ . '/../views/register.php';
            return;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = 'El email no es válido.';
            require __DIR__ . '/../views/register.php';
            return;
        }
        if (mb_strlen($password) < 6) {
            $message = 'La contraseña debe tener al menos 6 caracteres.';
            require __DIR__ . '/../views/register.php';
            return;
        }

        // Crear usuario
        $result = $this->userModel->create($username, $email, $password);
        if ($result === true) {
            // Éxito -> flash y redirigir al login
            $this->flash('success', 'Cuenta creada con éxito. Ahora puedes iniciar sesión.');
            header('Location: index.php?action=login');
            exit;
        }

        if ($result === 'duplicate') {
            $message = 'Usuario o email ya existen.';
        } else {
            $message = 'Ocurrió un error al registrar.';
        }

        // Fallo -> NO redirigir. Mostrar el registro con el mensaje y los campos (sin password)
        require __DIR__ . '/../views/register.php';
    }

    /** -------- Login -------- */
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $error = '';
            require __DIR__ . '/../views/login.php';
            return;
        }

        $username = trim((string)($_POST['username'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            $error = 'Usuario y contraseña son obligatorios.';
            require __DIR__ . '/../views/login.php';
            return;
        }

        // Buscar usuario
        $stmt = $this->db->prepare('SELECT id, username, password FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$user) {
            $error = 'Usuario o contraseña incorrectos.';
            require __DIR__ . '/../views/login.php';
            return;
        }

        $hash = (string)$user['password'];
        // Soporta bcrypt y texto plano (por compatibilidad)
        $ok = (str_starts_with($hash, '$2y$') || str_starts_with($hash, '$argon2'))
            ? password_verify($password, $hash)
            : hash_equals($hash, $password);

        if (!$ok) {
            $error = 'Usuario o contraseña incorrectos.';
            require __DIR__ . '/../views/login.php';
            return;
        }

        // OK
        $_SESSION['user_id']  = (int)$user['id'];
        $_SESSION['username'] = $user['username'];

        header('Location: index.php?action=dashboard');
        exit;
    }

    /** -------- Dashboard / Logout -------- */
    public function dashboard(): void
    {
        if (!empty($_SESSION['user_id'])) {
            $username = $_SESSION['username'] ?? 'Usuario';
            require __DIR__ . '/../views/dashboard.php';
            return;
        }
        header('Location: index.php?action=login');
        exit;
    }

    public function logout(): void
    {
        session_destroy();
        header('Location: index.php?action=login');
        exit;
    }
}
