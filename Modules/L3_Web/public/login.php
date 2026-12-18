<?php
require __DIR__.'/../includes/init.php';
require_once __DIR__.'/../classes/User.php';
require_once __DIR__.'/../includes/lock.php';

if (is_logged_in()) {
    redirect('/main.php');
}

$err = null;
$identifier = '';
$justRegistered = isset($_GET['inscrit']);
$justReset = isset($_GET['reinit']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $identifier = trim($_POST['identifier'] ?? '');
    $password = $_POST['password'] ?? '';
    $pdo = db();

    if (is_locked($pdo, $identifier)) {
        http_response_code(429);
        $err = 'Trop de tentatives. Réessaie dans 15 minutes.';
    } else {
        $query = $pdo->prepare(
            'SELECT id_utilisateur, pseudo, email, mot_de_passe_hash
             FROM utilisateur
             WHERE lower(pseudo) = lower(:identifier) OR lower(email) = lower(:identifier)'
        );
        $query->execute([':identifier' => $identifier]);
        $row = $query->fetch();

        $user = null;
        if ($row) {
            $user = new User($row['pseudo'], $row['email'], $row['mot_de_passe_hash'], (int) $row['id_utilisateur']);
        }

        if ($user !== null && $user->verifyPassword($password)) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user->getId();
            $_SESSION['username'] = $user->getUsername();
            redirect('/main.php');
        }

        if ($user === null) {
            password_hash($password, PASSWORD_DEFAULT);
        }

        record_failure($pdo, $identifier);
        $err = 'Identifiant ou mot de passe incorrect.';
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | Boogle!</title>
    <link rel="stylesheet" href="/assets/src/style.css">
</head>
<body>
    <?php include __DIR__.'/../includes/header.php';?>
    <main class="root auth-page">
        <h1>Connexion</h1>
        <?php if ($justReset): ?>
            <p class="success">Mot de passe modifié, tu peux te connecter.</p>
        <?php endif; ?> 
        <?php if ($justRegistered): ?>
            <p class="success" role="status">Compte créé, vous pouvez désormais vous connecter !</p>
        <?php endif;?>

        <?php if ($err !== null): ?>
            <p class="error" role="alert"><?= e($err) ?></p>
        <?php endif;?>

        <form method="post" action="/login.php" class="auth-form">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <label for="identifier">Pseudo ou Adresse mail</label>
            <input type="text" id="identifier" name="identifier" value="<?= e($identifier) ?>" autocomplete="username" required>

            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" autocomplete="current-password" required>

            <button type="submit">Se connecter</button>
        </form>
        <p>
            Mot de passe oublié? <a href="/accountrecovery.php">Récupérer votre compte</a>
        </p>
        <hr>
        <p>
            Toujours pas de compte?<strong><a href="/register.php"> Créez-en un!</a></strong>
        </p>
    </main>
    <?php include __DIR__.'/../includes/footer.php';?>
</body>
</html>