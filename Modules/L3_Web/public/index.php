<?php require __DIR__.'/../includes/init.php';?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>V-kmx's Boggle</title>
</head>
<body>
    <!-- Page header -->
    <?php include __DIR__.'/../includes/header.php';?>
    <!-- Main body -->
    <main class="root">
        <div class="mainframe">
            <h1 class="mf_title" aria-label="Boggle">
                <span aria-hidden="true">B</span>
                <span aria-hidden="true">O</span>
                <span aria-hidden="true">O</span>
                <span aria-hidden="true">G</span>
                <span aria-hidden="true">L</span>
                <span aria-hidden="true">E</span>
            </h1>
            <h2 class="subtitle">Le jeu de <strong>Boggle</strong> en ligne qui relie les générations</h2><h3 class="minitext"> (avec, au minimum, 3 mots...)</h3>
            <a href="login.php" id="btn_play_online">Jouer!</a>
        </div>
        <hr>
        <div class="gameinfo">
            <h2 class="subtitle">Comment jouer?!</h2><h3 class="minitext">(c'est très simple)</h3>
            <p class="rules">Vous avez <strong>3 minutes</strong> pour former un maximum de mots d'au moins<strong> 3 lettres</strong> à partir des cases dans la grille! <br>Que ce soit à l'horizontale, à la verticale ou en diagonale, <strong>tout est permis</strong> tant que vous ne réutiliser pas la même case dans un même mot.<br>Plus un mot est long, plus il rapporte de points!</p>
        </div>
    </main>
    <!-- Page footer -->
    <?php include __DIR__.'/../includes/footer.php';?>
</body>
</html>