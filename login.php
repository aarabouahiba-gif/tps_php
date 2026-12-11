<?php
require 'config.php';
$message = '';

if (isset($_SESSION['user'])) {
    header('Location: membre.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $mdp = $_POST['mdp'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($mdp, $user['mot_de_passe'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $user['id'], 'nom' => $user['nom'], 'email' => $user['email']];
        header('Location: membre.php');
        exit;
    }
    $message = "E-mail ou mot de passe incorrect.";
}
?>
<h1>TP05 - Connexion</h1>
<p><a href="index.php">Menu</a> | <a href="inscription.php">Créer un compte</a></p>
<p>Compte de test : aarab@test.com / ouahiba123</p>
<?php if ($message) echo "<p><b>" . h($message) . "</b></p>"; ?>
<form method="post">
  E-mail : <input type="text" name="email"><br><br>
  Mot de passe : <input type="password" name="mdp"><br><br>
  <button type="submit">Se connecter</button>
</form>
