<?php
require __DIR__.'/../includes/init.php';
require_login();

$grid = [
    ['E', 'A', 'L', 'G'],
    ['Qu', 'E', 'C', 'E'],
    ['S', 'T', 'R', 'R'],
    ['N', 'O', 'T', 'D'],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solo | Boogle!</title>
    <link rel="stylesheet" href="/assets/src/style.css">
</head>
<body>
    <?php include __DIR__.'/../includes/header.php';?>
    <main class="root">
        <h1 class="mf_title">Partie solo</h1>
        <p class="minitext">Grille : 4x4</p>

        <div class="gameactions">
            <a href="/main.php" class="btn_quit">Quitter</a>
        </div>

        <div class="gamelayout">
            <div class="game_left">
                <section class="panel timer">
                    <h2 class="subtitle">Temps restant</h2>
                    <p id="timer">03:00</p>
                </section>
                <section class="panelcounts">
                    <h2 class="subtitle">Mots existants</h2>
                    <p id="lengths">Nombre de mots par longueur</p>
                </section>
            </div>

            <div class="board" aria-label="grille de lettres">
                <?php foreach ($grid as $row): ?>
                    <?php foreach ($row as $letter): ?>
                        <div class="tile"><?= e($letter) ?></div>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </div>

            <div class="game_right">
                <p class="panelscore">Score : 0</p>
                <section class="panelfound">
                    <h2 class="subtitle">Mots trouvés</h2>
                    <ul id="words"></ul>
                </section>
            </div>
        </div>

        <form class="panel_wordentry">
            <fieldset>
                <label for="word">Vous avez repéré un mot ? Écrivez-le !</label>
                <input id="word" autocomplete="off">
                <button type="submit">Valider le mot</button>
            </fieldset>
        </form>
    </main>
    <?php include __DIR__.'/../includes/footer.php';?>
</body>
</html>