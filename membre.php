<?php
require 'config.php';

// Page privée : si pas connecté, retour au login
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
?>
<h1>Espace membre</h1>
<p>Bonjour <b><?= h($_SESSION['user']['nom']) ?></b> !</p>
<p>Ton e-mail : <?= h($_SESSION['user']['email']) ?></p>
<p>Ton numéro de membre : <?= (int)$_SESSION['user']['id'] ?></p>
<p><a href="logout.php">Se déconnecter</a></p>
