<?php
require 'config.php';
$N = 20; // nombre de messages affichés

// Choix du pseudo
if (isset($_POST['pseudo'])) {
    $pseudo = trim($_POST['pseudo']);
    if ($pseudo !== '' && strlen($pseudo) <= 30) {
        $_SESSION['pseudo'] = $pseudo;
    }
    header('Location: tp03_chat.php');
    exit;
}

// Changer de pseudo
if (isset($_GET['quitter'])) {
    unset($_SESSION['pseudo']);
    header('Location: tp03_chat.php');
    exit;
}

// Envoi d'un message
if (isset($_POST['message']) && isset($_SESSION['pseudo'])) {
    $msg = trim($_POST['message']);
    if ($msg !== '') {
        $stmt = $pdo->prepare("INSERT INTO messages (pseudo, contenu) VALUES (?, ?)");
        $stmt->execute([$_SESSION['pseudo'], $msg]);
    }
    header('Location: tp03_chat.php'); // évite le renvoi du formulaire
    exit;
}
?>
<h1>TP03 - Chat</h1>
<p><a href="index.php">Menu</a></p>

<?php if (!isset($_SESSION['pseudo'])): ?>
  <form method="post">
    Choisis un pseudo : <input type="text" name="pseudo" maxlength="30">
    <button type="submit">Entrer</button>
  </form>
<?php else: ?>
  <p>Connecté en tant que <b><?= h($_SESSION['pseudo']) ?></b> (<a href="?quitter=1">changer</a>)</p>
  <form method="post">
    <input type="text" name="message" id="msg" size="50" autofocus>
    <button type="submit">Envoyer</button>
    <a href="tp03_chat.php">Actualiser</a>
  </form>
  <hr>
  <?php
  $stmt = $pdo->query("SELECT * FROM messages ORDER BY id DESC LIMIT $N");
  $liste = array_reverse($stmt->fetchAll(PDO::FETCH_ASSOC)); // du plus ancien au plus récent
  foreach ($liste as $m) {
      echo "<p>[" . h($m['date_envoi']) . "] <b>" . h($m['pseudo']) . "</b> : " . h($m['contenu']) . "</p>";
  }
  if (!$liste) echo "<p>Aucun message pour l'instant.</p>";
  ?>
  <script>
    // actualisation automatique toutes les 5 s, seulement si on n'est pas en train d'écrire
    setInterval(function () {
      if (document.getElementById('msg').value === '') {
        location.href = 'tp03_chat.php';
      }
    }, 5000);
  </script>
<?php endif; ?>
