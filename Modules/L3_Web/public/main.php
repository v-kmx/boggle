<?php
require __DIR__.'/../includes/init.php';
require_login();

$games = [
    ['id' => 1, 'date' => '2026-04-01 00:00', 'players' => 'Alice, Anna', 'score' => 42, 'status' => 'Terminée'],
    ['id' => 2, 'date' => '2026-11-24 20:11', 'players' => 'Stuart, Benjamin', 'score' => 31, 'status' => 'Terminée'],
    ['id' => 3, 'date' => '2026-09-03 13:22', 'players' => 'Micheeeeel', 'score' => 0, 'status' => 'En cours'],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu | Boogle!</title>
    <link rel="stylesheet" href="/assets/src/style.css">
</head>
<body>
    <?php include __DIR__.'/../includes/header.php';?>
    <main class="root wide">
        <h1 class="mf_title">Menu</h1>

        <div class="menu-layout">
            <section class="block">
                <h2 class="subtitle">Jouer</h2>
                <div class="mode-cards">
                    <article class="mode-card">
                        <img class="mode-icon" src="/assets/img/solo.png" alt="" width="128" height="128">
                        <h3 class="boxtitle">Solo</h3>
                        <p>Partie classique de Boggle en solo! Pourrez-vous trouvez tous les mots de la grille?</p>
                        <div class="card-actions">
                            <a href="/game.php" id="btn_new_game_singleplayer">Nouvelle partie</a>
                        </div>
                    </article>

                    <article class="mode-card">
                        <img class="mode-icon" src="/assets/img/multiplayer.png" alt="" width="128" height="128">
                        <h3 class="boxtitle">Multijoueur</h3>
                        <p>Partie classique de Boggle en <strong>Multijoueur</strong>! Trouvez tous les mots de la grille avec vos amis!</p>
                        <div class="card-actions">
                            <a href="/lobby.php" id="btn_multiplayer">Créer un salon multijoueur</a>
                            <a href="/lobbies.php" id="btn_lobbies">Rechercher une partie</a>
                        </div>
                    </article>
                </div>
            </section>

            <section class="block">
                <h2 class="subtitle">Historique des parties</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Joueurs</th>
                            <th>Score</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($games as $game): ?>
                            <tr>
                                <td><?= e($game['date']) ?></td>
                                <td><?= e($game['players']) ?></td>
                                <td><?= e((string) $game['score']) ?></td>
                                <td><?= e($game['status']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <p><a href="/history.php">Voir tout l'historique</a></p>
            </section>
        </div>
    </main>
    <?php include __DIR__.'/../includes/footer.php';?>
</body>
</html>