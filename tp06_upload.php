<?php
require 'config.php';
$dossier = __DIR__ . '/uploads/';
if (!is_dir($dossier)) {
    mkdir($dossier, 0777, true);
}

$extensions = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'txt'];
$types = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf', 'text/plain'];
$tailleMax = 2 * 1024 * 1024; // 2 Mo
$message = '';

$erreursUpload = [
    UPLOAD_ERR_INI_SIZE => "Fichier trop gros (limite du serveur php.ini).",
    UPLOAD_ERR_FORM_SIZE => "Fichier trop gros (limite du formulaire).",
    UPLOAD_ERR_PARTIAL => "Le fichier n'a été envoyé qu'en partie.",
    UPLOAD_ERR_NO_FILE => "Aucun fichier choisi.",
    UPLOAD_ERR_NO_TMP_DIR => "Dossier temporaire manquant sur le serveur.",
    UPLOAD_ERR_CANT_WRITE => "Impossible d'écrire sur le disque.",
    UPLOAD_ERR_EXTENSION => "Envoi bloqué par une extension PHP.",
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['supprimer'])) {
        $stmt = $pdo->prepare("SELECT nom_stocke FROM fichiers WHERE id = ?");
        $stmt->execute([(int)$_POST['supprimer']]);
        $f = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($f) {
            @unlink($dossier . $f['nom_stocke']);
            $pdo->prepare("DELETE FROM fichiers WHERE id = ?")->execute([(int)$_POST['supprimer']]);
            $message = "Fichier supprimé.";
        }
    } else {
        $fichier = $_FILES['fichier'] ?? null;
        if (!$fichier) {
            $message = "Aucun fichier reçu.";
        } elseif ($fichier['error'] !== UPLOAD_ERR_OK) {
            $message = $erreursUpload[$fichier['error']] ?? "Erreur inconnue.";
        } else {
            $ext = strtolower(pathinfo($fichier['name'], PATHINFO_EXTENSION));
            $mime = mime_content_type($fichier['tmp_name']);

            if (!in_array($ext, $extensions)) {
                $message = "Extension non autorisée (" . h($ext) . ").";
            } elseif (!in_array($mime, $types)) {
                $message = "Type de fichier non autorisé (" . h($mime) . ").";
            } elseif ($fichier['size'] > $tailleMax) {
                $message = "Fichier trop gros (2 Mo maximum).";
            } else {
                $nouveauNom = uniqid('f_', true) . '.' . $ext;
                if (move_uploaded_file($fichier['tmp_name'], $dossier . $nouveauNom)) {
                    $stmt = $pdo->prepare("INSERT INTO fichiers (nom_original, nom_stocke, type_mime, taille) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$fichier['name'], $nouveauNom, $mime, $fichier['size']]);
                    $message = "Fichier envoyé avec succès.";
                } else {
                    $message = "Impossible de déplacer le fichier.";
                }
            }
        }
    }
}

$liste = $pdo->query("SELECT * FROM fichiers ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<h1>TP06 - Upload de fichiers</h1>
<p><a href="index.php">Menu</a></p>
<?php if ($message) echo "<p><b>$message</b></p>"; ?>

<form method="post" enctype="multipart/form-data">
  <input type="hidden" name="MAX_FILE_SIZE" value="<?= $tailleMax ?>">
  <input type="file" name="fichier">
  <button type="submit">Envoyer</button>
</form>
<p><small>Autorisés : jpg, png, gif, pdf, txt - 2 Mo maximum.</small></p>

<h2>Fichiers envoyés</h2>
<table border="1" cellpadding="5">
  <tr><th>Aperçu</th><th>Nom</th><th>Taille</th><th>Date</th><th>Actions</th></tr>
  <?php foreach ($liste as $f): ?>
  <tr>
    <td>
      <?php if (strpos($f['type_mime'], 'image/') === 0): ?>
        <img src="uploads/<?= h($f['nom_stocke']) ?>" width="80">
      <?php else: ?>-<?php endif; ?>
    </td>
    <td><a href="uploads/<?= h($f['nom_stocke']) ?>" download="<?= h($f['nom_original']) ?>"><?= h($f['nom_original']) ?></a></td>
    <td><?= round($f['taille'] / 1024, 1) ?> Ko</td>
    <td><?= h($f['date_upload']) ?></td>
    <td>
      <form method="post" onsubmit="return confirm('Supprimer ce fichier ?');">
        <input type="hidden" name="supprimer" value="<?= $f['id'] ?>">
        <button type="submit">Supprimer</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
  <?php if (!$liste): ?><tr><td colspan="5">Aucun fichier.</td></tr><?php endif; ?>
</table>
