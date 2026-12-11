<?php
require 'config.php';
$erreurs = [];
$nom = $email = $age = '';
$ok = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $age = trim($_POST['age'] ?? '');
    $mdp = $_POST['mdp'] ?? '';
    $mdp2 = $_POST['mdp2'] ?? '';

    if ($nom === '') {
        $erreurs['nom'] = "Le nom est obligatoire.";
    } elseif (!preg_match("/^[\p{L}\s'-]{2,50}$/u", $nom)) {
        $erreurs['nom'] = "Le nom doit contenir 2 à 50 lettres.";
    }

    if ($email === '') {
        $erreurs['email'] = "L'e-mail est obligatoire.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = "Format d'e-mail invalide.";
    }

    if ($age === '') {
        $erreurs['age'] = "L'âge est obligatoire.";
    } elseif (filter_var($age, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 120]]) === false) {
        $erreurs['age'] = "L'âge doit être un nombre entre 1 et 120.";
    }

    if ($mdp === '') {
        $erreurs['mdp'] = "Le mot de passe est obligatoire.";
    } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/', $mdp)) {
        $erreurs['mdp'] = "Minimum 8 caractères avec une majuscule, une minuscule et un chiffre.";
    }

    if ($mdp2 !== $mdp) {
        $erreurs['mdp2'] = "Les deux mots de passe sont différents.";
    }

    if (!$erreurs) {
        $ok = true;
    }
}

function err($erreurs, $champ) {
    if (isset($erreurs[$champ])) {
        echo "<br><small>" . h($erreurs[$champ]) . "</small>";
    }
}
?>
<h1>TP04 - Formulaire d'inscription</h1>
<p><a href="index.php">Menu</a></p>

<?php if ($ok): ?>
  <h2>Inscription validée</h2>
  <p>Nom : <?= h($nom) ?></p>
  <p>E-mail : <?= h($email) ?></p>
  <p>Âge : <?= h($age) ?></p>
  <p>Mot de passe : (non affiché pour la sécurité)</p>
<?php else: ?>
<form method="post" novalidate>
  Nom : <input type="text" name="nom" value="<?= h($nom) ?>"><?php err($erreurs, 'nom'); ?><br><br>
  E-mail : <input type="text" name="email" value="<?= h($email) ?>"><?php err($erreurs, 'email'); ?><br><br>
  Âge : <input type="text" name="age" value="<?= h($age) ?>"><?php err($erreurs, 'age'); ?><br><br>
  Mot de passe : <input type="password" name="mdp"><?php err($erreurs, 'mdp'); ?><br><br>
  Confirmer : <input type="password" name="mdp2"><?php err($erreurs, 'mdp2'); ?><br><br>
  <button type="submit">S'inscrire</button>
</form>
<?php endif; ?>
