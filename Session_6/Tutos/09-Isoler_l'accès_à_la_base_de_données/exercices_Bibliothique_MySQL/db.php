<?php
$host = '127.0.0.1';
$dbname = 'bibliotheque';
$username = 'root';
$password = '0608212337LB';
try {
    $dsn = "mysql:host={$host};dbname={$dbname};charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    // echo('connected');
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}