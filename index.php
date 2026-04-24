<?php
require 'connection.php';
require 'post.php';

$message = '';
$error = '';

$titre = '';
$contenu = '';
$auteur = '';

$database = new Database();
$pdo = $database->getConnection();
$post = $pdo ? new Post($pdo) : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre'] ?? '');
    $contenu = trim($_POST['contenu'] ?? '');
    $auteur = trim($_POST['auteur'] ?? '');

    if (!$pdo) {
        $error = 'Erreur de connexion a la base de donnees : ' . $database->error;
    } elseif ($titre === '' || $contenu === '' || $auteur === '') {
        $error = 'Tous les champs sont obligatoires.';
    } else {
        try {
            $post->titre = $titre;
            $post->contenu = $contenu;
            $post->auteur = $auteur;

            if ($post->create()) {
                $message = 'Article ajoute avec succes.';
                $titre = '';
                $contenu = '';
                $auteur = '';
            } else {
                $error = 'Erreur lors de l ajout de l article.';
            }
        } catch (PDOException $e) {
            if ($e->getCode() === '42S02') {
                $error = 'La table posts est introuvable. Importez le fichier schema.sql dans la base blogdb.';
            } else {
                $error = 'Erreur SQL : ' . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un article</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="page">
        <section class="card">
            <p class="eyebrow">Administration</p>
            <h1>Creer un nouvel article</h1>
            <p class="subtitle">Ajoutez un article dans la table posts avec un titre, un contenu et le nom de son auteur.</p>

            <?php if ($message !== ''): ?>
                <p class="alert success"><?= htmlspecialchars($message) ?></p>
            <?php endif; ?>

            <?php if ($error !== ''): ?>
                <p class="alert error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form method="post">
                <div class="field">
                    <label for="titre">Titre</label>
                    <input type="text" id="titre" name="titre" value="<?= htmlspecialchars($titre) ?>" required>
                </div>

                <div class="field">
                    <label for="contenu">Contenu</label>
                    <textarea id="contenu" name="contenu" required><?= htmlspecialchars($contenu) ?></textarea>
                </div>

                <div class="field">
                    <label for="auteur">Auteur</label>
                    <input type="text" id="auteur" name="auteur" value="<?= htmlspecialchars($auteur) ?>" required>
                </div>

                <button type="submit">Ajouter l article</button>
            </form>
        </section>
    </main>
</body>
</html>
