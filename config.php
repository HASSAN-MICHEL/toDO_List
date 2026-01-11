<?php
// Configuration PostgreSQL
$host = 'localhost';
$port = '5432';
$dbname = 'todolist';
$user = 'postgres';
$password = 'HASSAN237';

try {
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";
    $pdo = new PDO($dsn, $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Créer la table si elle n'existe pas
    $createTable = "
        CREATE TABLE IF NOT EXISTS todo (
            id SERIAL PRIMARY KEY,
            title VARCHAR(2048) NOT NULL,
            done BOOLEAN DEFAULT FALSE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ";
    $pdo->exec($createTable);
    
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>