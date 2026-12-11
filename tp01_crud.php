<?php
require 'config.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $nom = trim($_POST['nom'] ?? '');
    $prix = $_POST['prix'] ?? '';
    $quantite = $_POST['quantite'] ?? '';

    if ($action === 'supprimer') {
        $stmt = $pdo->prepare("DELETE FROM produits WHERE id = ?");
        $stmt->execute([(int)$_POST['id']]);
        $message = "Produit supprimé.";
    } elseif ($nom === '' || !is_numeric($prix) || !ctype_digit($quantite)) {
        $message = "Erreur : remplis bien tous les champs (prix et quantité en chiffres).";
    } elseif ($action === 'ajouter') {
        $stmt = $pdo->prepare("INSERT INTO produits (nom, prix, quantite) VALUES (?, ?, ?)");
        $stmt->execute([$nom, $prix, $quantite]);
        $message = "Produit ajouté avec succès.";
    } elseif ($action === 'modifier') {
        $stmt = $pdo->prepare("UPDATE produits SET nom = ?, prix = ?, quantite = ? WHERE id = ?");
        $stmt->execute([$nom, $prix, $quantite, (int)$_POST['id']]);
        $message = "Produit modifié.";
    }
}

// Mode édition : on pré-remplit le formulaire
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Recherche et tri
$q = trim($_GET['q'] ?? '');
$tri = $_GET['tri'] ?? 'id';
if (!in_array($tri, ['id', 'nom', 'prix', 'quantite'])) {
    $tri = 'id';
}
$stmt = $pdo->prepare("SELECT * FROM produits WHERE nom LIKE ? ORDER BY $tri");
$stmt->execute(["%$q%"]);
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<h1>TP01 - CRUD Produits</h1>
<p><a href="index.php">Menu</a></p>
<?php if ($message) echo "<p><b>" . h($message) . "</b></p>"; ?>

<h2><?= $edit ? 'Modifier le produit' : 'Ajouter un produit' ?></h2>
<form method="post" action="tp01_crud.php">
  <input type="hidden" name="action" value="<?= $edit ? 'modifier' : 'ajouter' ?>">
  <?php if ($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><?php endif; ?>
  Nom : <input type="text" name="nom" value="<?= h($edit['nom'] ?? '') ?>"><br>
  Prix : <input type="text" name="prix" value="<?= h($edit['prix'] ?? '') ?>"><br>
  Quantité : <input type="text" name="quantite" value="<?= h($edit['quantite'] ?? '') ?>"><br>
  <button type="submit"><?= $edit ? 'Enregistrer' : 'Ajouter' ?></button>
  <?php if ($edit): ?><a href="tp01_crud.php">Annuler</a><?php endif; ?>
</form>

<h2>Liste</h2>
<form method="get">
  Recherche : <input type="text" name="q" value="<?= h($q) ?>">
  Trier par :
  <select name="tri">
    <?php foreach (['id', 'nom', 'prix', 'quantite'] as $t): ?>
      <option value="<?= $t ?>" <?= $tri === $t ? 'selected' : '' ?>><?= $t ?></option>
    <?php endforeach; ?>
  </select>
  <button type="submit">OK</button>
</form>
<br>
<table border="1" cellpadding="5">
  <tr><th>ID</th><th>Nom</th><th>Prix</th><th>Quantité</th><th>Actions</th></tr>
  <?php foreach ($produits as $p): ?>
  <tr>
    <td><?= $p['id'] ?></td>
    <td><?= h($p['nom']) ?></td>
    <td><?= h($p['prix']) ?></td>
    <td><?= h($p['quantite']) ?></td>
    <td>
      <a href="?edit=<?= $p['id'] ?>">Modifier</a>
      <form method="post" style="display:inline" onsubmit="return confirm('Vraiment supprimer ce produit ?');">
        <input type="hidden" name="action" value="supprimer">
        <input type="hidden" name="id" value="<?= $p['id'] ?>">
        <button type="submit">Supprimer</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
  <?php if (!$produits): ?><tr><td colspan="5">Aucun produit.</td></tr><?php endif; ?>
</table>
