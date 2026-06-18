<?php
declare(strict_types=1);

function getDb(): PDO
{

    static $pdo = null;
    
    if ($pdo === null) {

        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            $_ENV['DB_HOST'],
            $_ENV['DB_PORT'],
            $_ENV['DB_NAME'],
            $_ENV['DB_CHARSET'] ?? 'utf8mb4'
        );
        
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            
            // Avec false : les paramètres sont envoyés SÉPARÉMENT à MySQL via le protocole binaire
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        
        // Si la connexion échoue, PDOException sera levée.
        $pdo = new PDO($dsn, $_ENV['DB_USER'], $_ENV['DB_PASS'], $options);
    }
    
    return $pdo;
}
