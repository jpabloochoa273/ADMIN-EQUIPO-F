<?php
namespace Models;

use PDO;

class Attempt
{
    public static function save(PDO $db, int $userId, int $questionId, int $optionId, bool $isCorrect): void
    {
        $stmt = $db->prepare("
            INSERT INTO attempts (user_id, question_id, option_id, is_correct)
            VALUES (:uid, :qid, :oid, :ok)
        ");
        $stmt->execute([
            ':uid' => $userId,
            ':qid' => $questionId,
            ':oid' => $optionId,
            ':ok'  => $isCorrect ? 1 : 0,
        ]);
    }

    public static function stats(PDO $db, int $userId): array
    {
        $total = (int)$db->query("SELECT COUNT(*) FROM attempts WHERE user_id = {$userId}")->fetchColumn();
        $correct = (int)$db->query("SELECT COUNT(*) FROM attempts WHERE user_id = {$userId} AND is_correct = 1")->fetchColumn();
        return ['total' => $total, 'correct' => $correct];
    }
}
