<?php
namespace Models;

use PDO;
use PDOException;

class Database
{
    // Variable estática para mantener una sola conexión en toda la app
    private static ?PDO $pdo = null;

    /**
     * Retorna una conexión PDO única (singleton).
     */
    public static function getConnection(): PDO
    {
        if (self::$pdo === null) {
            $host = 'localhost';
            $db   = 'login_mvc';
            $user = 'root';
            $pass = '';
            $charset = 'utf8mb4';

            $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ];

            try {
                self::$pdo = new PDO($dsn, $user, $pass, $options);
            } catch (PDOException $e) {
                // Nunca mostrar detalles sensibles en producción
                exit('❌ Error de conexión a la base de datos.');
            }
        }

        return self::$pdo;
    }
}
