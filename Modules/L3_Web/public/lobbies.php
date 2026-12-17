<?php
require __DIR__.'/../includes/init.php';
require_login();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parties en multijoueur | Boogle!</title>
    <link rel="stylesheet" href="/assets/src/style.css">
</head>
<body>
    <?php include __DIR__.'/../includes/header.php';?>
    <main class="root">
        <h1 class="mf_title">Recherche de parties en multijoueur</h1>
        <p>Les lobbies (Salons multijoueurs) sont encore en préparation!<br>Les parties à plusieurs ne sont pas encore disponibles mais arriveront bientôt.</p>
        <p><a href="/main.php">Retour au menu</a></p>
    </main>
    <?php include __DIR__.'/../includes/footer.php';?>
</body>
</html>