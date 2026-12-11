<?php
require 'config.php';
$message = '';

function nouveauCaptcha() {
    $a = rand(1, 9);
    $b = rand(1, 9);
    $_SESSION['question'] = "$a + $b";
    $_SESSION['captcha'] = $a + $b;
}

if (isset($_GET['refresh']) || !isset($_SESSION['captcha'])) {
    nouveauCaptcha();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $reponse = trim($_POST['reponse'] ?? '');

    if ($reponse !== '' && ctype_digit($reponse) && (int)$reponse === $_SESSION['captcha']) {
        $message = "Bravo " . h($nom) . ", tu es bien humain. Formulaire accepté.";
    } else {
        $message = "Mauvaise réponse, essaie avec le nouveau calcul.";
    }
    nouveauCaptcha(); // on renouvelle à chaque tentative
}
?>
<h1>TP02 - Captcha</h1>
<p><a href="index.php">Menu</a></p>
<?php if ($message) echo "<p><b>$message</b></p>"; ?>
<form method="post">
  Nom : <input type="text" name="nom"><br><br>
  Combien font <b><?= h($_SESSION['question']) ?></b> ?
  <input type="text" name="reponse" size="3">
  <a href="?refresh=1">Nouveau calcul</a><br><br>
  <button type="submit">Envoyer</button>
</form>
