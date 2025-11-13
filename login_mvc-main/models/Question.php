<?php
namespace Models;

use PDO;

class Question
{
    public static function randomWithOptions(PDO $db): ?array
    {
        // 1. Trae 1 pregunta aleatoria
        $q = $db->query("SELECT * FROM questions ORDER BY RAND() LIMIT 1");
        $question = $q->fetch(PDO::FETCH_ASSOC);
        if (!$question) return null;

        // 2. Trae sus opciones
        $stmt = $db->prepare("SELECT id, text, is_correct FROM options WHERE question_id = :qid ORDER BY RAND()");
        $stmt->execute([':qid' => $question['id']]);
        $options = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return [
            'question' => $question,
            'options'  => $options,
        ];
    }

    public static function optionById(PDO $db, int $optionId): ?array
    {
        $stmt = $db->prepare("
            SELECT o.id, o.text, o.is_correct, o.question_id, q.text AS question_text
            FROM options o
            JOIN questions q ON q.id = o.question_id
            WHERE o.id = :oid
        ");
        $stmt->execute([':oid' => $optionId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }
}
