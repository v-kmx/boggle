<?php
require __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../classes/Mailer.php';

if (is_logged_in()) {
    redirect('/main.php');
}

$sent = false;
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $email = strtolower(trim($_POST['email'] ?? ''));

    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        try {
            $pdo = db();

            $query = $pdo->prepare('SELECT id_utilisateur FROM utilisateur WHERE lower(email) = :email');
            $query->execute([':email' => $email]);
            $id = $query->fetchColumn();

            if ($id !== false) {
                $token = bin2hex(random_bytes(32));

                $pdo->beginTransaction();

                $query = $pdo->prepare('DELETE FROM reset_token WHERE id_utilisateur = :id');
                $query->execute([':id' => $id]);

                $query = $pdo->prepare(
                    "INSERT INTO reset_token (id_utilisateur, token_hash, date_expiration)
                     VALUES (:id, :hash, now() + interval '10 minutes')"
                );
                $query->execute([
                    ':id' => $id,
                    ':hash' => hash('sha256', $token),
                ]);

                $pdo->commit();

                $baseUrl = rtrim(getenv('APP_URL') ?: 'http://localhost:8000', '/');
                $link = $baseUrl.'/resetpassword.php?token='.$token;

                Mailer::send(
                    $email,
                    'Boogle! (par vkmx) - Réinitialisation du mot de passe',
                    "Bonjour,\n\nVous avez demandé une réinitialisation de votre mot de passe. Ouvrez ce lien pour procéder (valable 10 minutes, usage unique) :\n\n"
                    . $link
                );
            }
        } catch (Throwable $e) {
            if (isset($pdo) && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('accountrecovery: '.$e->getMessage());
        }
    }

    $sent = true;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Récuperer mon compte | Boogle!</title>
    <link rel="stylesheet" href="/assets/src/style.css">
</head>
<body>
<?php require __DIR__ . '/../includes/header.php'; ?>

<main class="root auth-page">
    <h1 class="mf_title">Mot de passe oublié</h1>

    <?php if ($sent): ?>
        <p class="success">Si un compte correspond à cette adresse, un email vient d'être envoyé. Pense à vérifier tes spams.</p>
    <?php endif; ?>

    <form method="post" action="/accountrecovery.php" class="auth-form">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <label for="email">Adresse email</label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" required>
        <button type="submit">Envoyer le lien</button>
    </form>

    <p><a href="/login.php">Retour à la connexion</a></p>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>