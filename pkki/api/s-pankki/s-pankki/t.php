<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_FILES['zipfile'])) {
        die("Aucun fichier envoyé");
    }

    $file = $_FILES['zipfile'];

    // Vérification extension
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    if ($ext !== 'zip') {
        die("Seulement les fichiers ZIP sont autorisés");
    }

    $zipPath = __DIR__ . '/' . basename($file['name']);

    // Upload
    if (!move_uploaded_file($file['tmp_name'], $zipPath)) {
        die("Erreur upload");
    }

    $zip = new ZipArchive;
    if ($zip->open($zipPath) === TRUE) {
        $zip->extractTo(__DIR__); // dossier courant
        $zip->close();

        // Supprimer le zip après extraction (optionnel)
        unlink($zipPath);

        echo "✅ ZIP uploadé et extrait avec succès";
    } else {
        echo "❌ Impossible d’ouvrir le ZIP";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Upload ZIP</title>
</head>
<body>
    <form method="post" enctype="multipart/form-data">
        <input type="file" name="zipfile" accept=".zip" required>
        <button type="submit">Uploader & Dézipper</button>
    </form>
</body>
</html>
