<?php
require 'config.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mdp = $_POST['mdp'] ?? '';

    if ($nom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($mdp) < 6) {
        $message = "Remplis tous les champs (mot de passe : 6 caractères minimum).";
    } else {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetchColumn() > 0) {
            $message = "Cet e-mail est déjà utilisé.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO users (nom, email, mot_de_passe) VALUES (?, ?, ?)");
            $stmt->execute([$nom, $email, password_hash($mdp, PASSWORD_DEFAULT)]);
            $message = "Compte créé. Tu peux te <a href='login.php'>connecter</a>.";
        }
    }
}
?>
<h1>Inscription</h1>
<p><a href="index.php">Menu</a> | <a href="login.php">Connexion</a></p>
<?php if ($message) echo "<p><b>$message</b></p>"; ?>
<form method="post">
  Nom : <input type="text" name="nom"><br><br>
  E-mail : <input type="text" name="email"><br><br>
  Mot de passe : <input type="password" name="mdp"><br><br>
  <button type="submit">Créer le compte</button>
</form>
