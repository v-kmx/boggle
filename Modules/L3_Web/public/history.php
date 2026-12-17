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
    <title>Historique | Boogle!</title>
    <link rel="stylesheet" href="/assets/src/style.css">
</head>
<body>
    <?php include __DIR__.'/../includes/header.php';?>
    <main class="root">
        <h1>Historique des parties</h1>
        <table>
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Date</th>
                    <th>Joueurs</th>
                    <th>Score</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($games as $game): ?>
                    <tr>
                        <td><?= e((string) $game['id']) ?></td>
                        <td><?= e($game['date']) ?></td>
                        <td><?= e($game['players']) ?></td>
                        <td><?= e((string) $game['score']) ?></td>
                        <td><?= e($game['status']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p><a href="/main.php">Retour au menu</a></p>
    </main>
    <?php include __DIR__.'/../includes/footer.php';?>
</body>
</html>