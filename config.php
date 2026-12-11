<?php
// Réglages XAMPP par défaut. Si MySQL tourne sur le port 3307, change $port.
$host = 'localhost';
$port = 3306;
$dbname = 'tp_php';
$user = 'root';
$pass = '';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function h($texte) {
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connexion impossible : " . h($e->getMessage()) .
        "<br><br>Vérifie que MySQL est démarré dans XAMPP, puis ouvre <a href='install.php'>install.php</a> une fois.");
}
