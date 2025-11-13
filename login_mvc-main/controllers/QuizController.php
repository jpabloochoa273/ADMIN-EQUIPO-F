<?php
namespace Controllers;

use Models\Question;
use Models\Attempt;
use Models\Database;
use PDO;

class QuizController
{
    private PDO $db;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Conexión
        $this->db = Database::getConnection();

        // Proteger rutas del quiz
        if (empty($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }
    }

    /**
     * Inicializa variables de partida si no existen
     */
    private function ensureGame(): void
    {
        if (!isset($_SESSION['quiz_total']))  $_SESSION['quiz_total']  = 10; // total preguntas
        if (!isset($_SESSION['quiz_count']))  $_SESSION['quiz_count']  = 0;  // respondidas
        if (!isset($_SESSION['quiz_score']))  $_SESSION['quiz_score']  = 0;  // aciertos
        if (!isset($_SESSION['lives']))       $_SESSION['lives']       = 3;  // vidas
    }

    public function play(): void
    {
        $this->ensureGame();

        // Si ya no hay vidas, terminar
        if (($_SESSION['lives'] ?? 0) <= 0) {
            $_SESSION['ended_by'] = 'lives';
            $isLast  = true;
            $message = "Sin vidas restantes.";
            require __DIR__ . '/../views/result.php';
            return;
        }

        // Obtener pregunta y opciones
        $data = Question::randomWithOptions($this->db);
        if (!$data) {
            $message = "No hay preguntas disponibles.";
            $questionText = null;
            require __DIR__ . '/../views/result.php';
            return;
        }

        $question = $data['question'];
        $options  = $data['options'];

        // Progreso y datos para la vista
        $progress = (($_SESSION['quiz_count'] ?? 0) / ($_SESSION['quiz_total'] ?? 10)) * 100.0;
        $current  = ($_SESSION['quiz_count'] ?? 0) + 1; // número de pregunta (1..10)
        $total    = $_SESSION['quiz_total'];
        $lives    = $_SESSION['lives'];

        require __DIR__ . '/../views/play.php';
    }

    public function answer(): void
    {
        $optionId = isset($_POST['option_id']) ? (int)$_POST['option_id'] : 0;
        if (!$optionId) { header('Location: index.php?action=play'); exit; }

        $opt = Question::optionById($this->db, $optionId);
        if (!$opt) { header('Location: index.php?action=play'); exit; }

        $isCorrect    = (bool)$opt['is_correct'];
        $userId       = (int)$_SESSION['user_id'];
        $questionId   = (int)$opt['question_id'];
        $questionText = $opt['question_text'];

        // Persistimos intento
        Attempt::save($this->db, $userId, $questionId, $optionId, $isCorrect);

        // Marcador + vidas
        if ($isCorrect) {
            $_SESSION['quiz_score'] = ($_SESSION['quiz_score'] ?? 0) + 1;
            $message = "¡Correcto! 🎉";
        } else {
            $_SESSION['lives'] = max(0, ($_SESSION['lives'] ?? 1) - 1);
            $message = "Incorrecto 😅";
        }

        // Avanzar contador
        $_SESSION['quiz_count'] = ($_SESSION['quiz_count'] ?? 0) + 1;

        // ¿terminó?
        $isLast = false;
        if (($_SESSION['lives'] ?? 0) <= 0) {
            $_SESSION['ended_by'] = 'lives';
            $isLast = true;
        } elseif (($_SESSION['quiz_count'] ?? 0) >= ($_SESSION['quiz_total'] ?? 10)) {
            $_SESSION['ended_by'] = 'completed';
            $isLast = true;
        }

        // Si terminó, calcula feedback final (opcional guardar en sesión)
        if ($isLast) {
            $score = $_SESSION['quiz_score'] ?? 0;
            $total = $_SESSION['quiz_total'] ?? 10;
            $_SESSION['final_score']    = $score;
            $_SESSION['final_feedback'] = $this->generateFeedback($score, $total);
        }

        require __DIR__ . '/../views/result.php';
    }

    public function result(): void
    {
        // La vista result.php lee estado desde $_SESSION y variables que setea answer()/play()
        require __DIR__ . '/../views/result.php';
    }

    /**
     * Mensaje de retroalimentación según calificación
     */
    private function generateFeedback(int $score, int $total): string
    {
        $calificacion = ($total > 0) ? round(($score / $total) * 10, 1) : 0.0;

        if ($calificacion < 7) {
            return "😓 Tu calificación final es $calificacion. Reprobado, ¡puedes mejorar!";
        } elseif ($calificacion < 9) {
            return "👏 Muy bien — Tu calificación final es $calificacion. ¡Buen trabajo!";
        } else {
            return "🌟 Excelente — Tu calificación final es $calificacion. ¡Lo hiciste increíble!";
        }
    }
}
