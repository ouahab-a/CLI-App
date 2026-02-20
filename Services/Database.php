<?php
// src/Service/Database.php
namespace App\Service;

use PDO;
use PDOException;

class Database
{
    public static function getConnection(): PDO
    {
        try {
            return new PDO(
                'mysql:host=127.0.0.1;dbname=cli_app;charset=utf8mb4',
                'cli_app',
                'void',
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        } catch (PDOException $e) {
            throw new \RuntimeException('DB connection failed: ' . $e->getMessage());
        }
    }
}