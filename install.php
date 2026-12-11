<?php
// À ouvrir UNE fois : http://localhost/tp_php/install.php
$host = 'localhost';
$port = 3306;
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->exec("CREATE DATABASE IF NOT EXISTS tp_php CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
    $pdo->exec("USE tp_php");

    $pdo->exec("CREATE TABLE IF NOT EXISTS produits (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nom VARCHAR(100) NOT NULL,
        prix DECIMAL(10,2) NOT NULL,
        quantite INT NOT NULL
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        pseudo VARCHAR(30) NOT NULL,
        contenu TEXT NOT NULL,
        date_envoi DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nom VARCHAR(100) NOT NULL,
        email VARCHAR(150) NOT NULL UNIQUE,
        mot_de_passe VARCHAR(255) NOT NULL
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS fichiers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nom_original VARCHAR(255) NOT NULL,
        nom_stocke VARCHAR(255) NOT NULL,
        type_mime VARCHAR(100) NOT NULL,
        taille INT NOT NULL,
        date_upload DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    // Utilisateur de test : aarab@test.com / ouahiba123
    $verif = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
    $verif->execute(['admin@test.com']);
    if ($verif->fetchColumn() == 0) {
        $ins = $pdo->prepare("INSERT INTO users (nom, email, mot_de_passe) VALUES (?, ?, ?)");
        $ins->execute(['Admin', 'aarab@test.com', password_hash('ouahiba123', PASSWORD_DEFAULT)]);
    }

    echo "<p>Base <b>tp_php</b> et tables créées. Utilisateur de test : aarab@test.com / ouahiba123</p>";
    echo "<p><a href='index.php'>Aller au menu</a></p>";
} catch (PDOException $e) {
    echo "<p>Erreur : " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p>Ouvre le fichier LISEZMOI.txt, partie 'MySQL ne démarre pas'.</p>";
}
