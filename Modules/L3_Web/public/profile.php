<?php
require __DIR__.'/../includes/init.php';
require_login();

$query = db()->prepare(
    'SELECT u.pseudo, u.email, u.date_inscription, p.nom, p.prenom, p.bio
     FROM utilisateur u
     LEFT JOIN profil p USING (id_utilisateur)
     WHERE u.id_utilisateur = :id'
);
$query->execute([':id' => $_SESSION['user_id']]);
$profile = $query->fetch();
$registeredOn = (new DateTime($profile['date_inscription']))->format('d/m/Y');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil | Boogle!</title>
    <link rel="stylesheet" href="/assets/src/style.css">
</head>
<body>
    <?php include __DIR__.'/../includes/header.php';?>
    <main class="root">
        <h1 class="mf_title">Mon profil</h1>

        <img src="/assets/img/defaultAvatar.png" alt="Avatar">

        <table>
            <tbody>
                <tr>
                    <th scope="row">Pseudo</th>
                    <td><?= e($profile['pseudo']) ?></td>
                </tr>
                <tr>
                    <th scope="row">Email</th>
                    <td><?= e($profile['email']) ?></td>
                </tr>
                <tr>
                    <th scope="row">Membre depuis le</th>
                    <td><?= e($registeredOn) ?></td>
                </tr>
                <tr>
                    <th scope="row">Nom</th>
                    <td><?= e($profile['nom'] ?? '') ?: '—' ?></td>
                </tr>
                <tr>
                    <th scope="row">Prénom</th>
                    <td><?= e($profile['prenom'] ?? '') ?: '—' ?></td>
                </tr>
                <tr>
                    <th scope="row">Bio</th>
                    <td><?= e($profile['bio'] ?? '') ?: '—' ?></td>
                </tr>
            </tbody>
        </table>

        <p><a href="/main.php">Retour au menu</a></p>
    </main>
    <?php include __DIR__.'/../includes/footer.php';?>
</body>
</html>