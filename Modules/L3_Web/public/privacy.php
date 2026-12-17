<?php
require __DIR__.'/../includes/init.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Politique de Confidentialité | Boogle!</title>
    <link rel="stylesheet" href="/assets/src/style.css">
</head>
<body>
    <?php include __DIR__.'/../includes/header.php';?>
    <main class="root">
        <h1>Mentions légales et confidentialité</h1>

        <section>
            <h2 class="subtitle">Éditeur du site</h2>
            <p>
                Ce site est un projet pédagogique SAE en BUT Informatique,
                IUT de Champs-sur-Marne, (Université Gustave Eiffel). Il est édité à titre non
                commercial par KITADI MUNDUNGA Vianney.
            </p>
            <p>Contact : <strong>kitadimundunga@edu.univ-eiffel.fr</strong></p>
        </section>

        <section>
            <h2 class="subtitle">Hébergement</h2>
            <ul>
                <li>Site web : Render, serveurs situés à Francfort (Allemagne, Union européenne).</li>
                <li>Base de données : Neon (PostgreSQL), serveurs situés à Francfort (Allemagne, Union européenne).</li>
            </ul>
        </section>

        <section>
            <h2 class="subtitle">Données collectées</h2>
            <p>Lors de la création d'un compte, le site enregistre :</p>
            <ul>
                <li>votre pseudo ;</li>
                <li>votre adresse email ;</li>
                <li>votre mot de passe, sous forme hachée (jamais explicite) ;</li>
                <li>la date de création du compte.</li>
            </ul>
        </section>

        <section>
            <h2 class="subtitle">Finalités</h2>
            <p>
                Ces données servent uniquement à créer votre compte, vous authentifier et vous
                permettre de réinitialiser votre mot de passe. Elles ne sont ni vendues, ni
                utilisées à des fins publicitaires ou statistiques.
            </p>
        </section>

        <section>
            <h2 class="subtitle">Cookies</h2>
            <p>
                Le site utilise un seul cookie, de session, nécessaire à la connexion. Il est
                supprimé à la fermeture du navigateur ou à la déconnexion. Aucun cookie de suivi
                ou de publicité n'est utilisé.
            </p>
        </section>

        <section>
            <h2 class="subtitle">Durée de conservation</h2>
            <p>
                Les données sont conservées pendant la durée de l'évaluation du projet (soit jusqu'à mi-janvier), puis
                supprimées avec la base de données.
            </p>
        </section>

        <section>
            <h2 class="subtitle">Vos droits</h2>
            <p>
                Vous pouvez demander l'accès à vos données, leur rectification ou leur suppression
                en écrivant à l'adresse de contact ci-dessus. Vous pouvez aussi introduire une
                réclamation auprès de la CNIL (<a href="https://www.cnil.fr">www.cnil.fr</a>).
            </p>
        </section>

        <p><a href="/">Retour à l'accueil</a></p>
    </main>
    <?php include __DIR__.'/../includes/footer.php';?>
</body>
</html>