<?php
require __DIR__ . '/../includes/init.php';

if (is_logged_in()) {
    redirect('/main.php');
}

$token = $_POST['token'] ?? $_GET['token'] ?? '';
$token = is_string($token) ? $token : '';
$tokenHash = hash('sha256', $token);
$valid = false;
$err = null;

if (preg_match('/^[0-9a-f]{64}$/', $token)) {
    $query = db()->prepare(
        'SELECT 1 FROM reset_token
         WHERE token_hash = :hash AND utilise = false AND date_expiration > now()'
    );
    $query->execute([':hash' => $tokenHash]);
    $valid = $query->fetchColumn() !== false;
}

if ($valid && $_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if ($password !== $password2) {
        $err = 'Les deux mots de passe ne correspondent pas.';
    } elseif (mb_strlen($password) < 12) {
        $err = 'Le mot de passe doit contenir au minimum 12 caractères.';
    } else {
        try {
            $pdo = db();
            $pdo->beginTransaction();

            $query = $pdo->prepare(
                'UPDATE reset_token SET utilise = true
                 WHERE token_hash = :hash AND utilise = false AND date_expiration > now()
                 RETURNING id_utilisateur'
            );
            $query->execute([':hash' => $tokenHash]);
            $id = $query->fetchColumn();

            if ($id === false) {
                $pdo->rollBack();
                $valid = false;
            } else {
                $query = $pdo->prepare('UPDATE utilisateur SET mot_de_passe_hash = :hash WHERE id_utilisateur = :id');
                $query->execute([
                    ':hash' => password_hash($password, PASSWORD_DEFAULT),
                    ':id' => $id,
                ]);

                $query = $pdo->prepare('DELETE FROM reset_token WHERE id_utilisateur = :id');
                $query->execute([':id' => $id]);

                $pdo->commit();
                redirect('/login.php?reinit=1');
            }
        } catch (PDOException $e) {
            if (isset($pdo) && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('resetpassword: ' . $e->getMessage());
            $err = 'Une erreur est survenue, réessaie plus tard.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouveau mot de passe | Boogle!</title>
    <link rel="stylesheet" href="/assets/src/style.css">
</head>
<body>
<?php require __DIR__ . '/../includes/header.php'; ?>

<main class="root auth-page">
    <h1 class="mf_title">Nouveau mot de passe</h1>

    <?php if (!$valid): ?>
        <p class="error">Ce lien est invalide ou a expiré.</p>
        <p><a href="/accountrecovery.php">Faire une nouvelle demande</a></p>
    <?php else: ?>
        <?php if ($err !== null): ?>
            <p class="error"><?= e($err) ?></p>
        <?php endif; ?>

        <form method="post" action="/resetpassword.php" class="auth-form">
            <input type="hidden" name="token" value="<?= e($token) ?>">

            <label for="password">Nouveau mot de passe</label>
            <input type="password" id="password" name="password" minlength="12" autocomplete="new-password" required>

            <label for="password2">Confirmer le mot de passe</label>
            <input type="password" id="password2" name="password2" minlength="12" autocomplete="new-password" required>

            <button type="submit">Changer le mot de passe</button>
        </form>
    <?php endif; ?>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>