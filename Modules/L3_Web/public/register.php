<?php
require __DIR__.'/../includes/init.php';
require_once __DIR__.'/../classes/User.php';

if (is_logged_in()) {
    redirect('/main.php');
}

$err = null;
$username = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');

    try {
        if (($_POST['password'] ?? '') !== ($_POST['password2'] ?? '')) {
            throw new InvalidArgumentException('Les deux mots de passe ne correspondent pas.');
        }

        $user = User::create($username, $email, $_POST['password'] ?? '');

        $pdo = db();
        $pdo->beginTransaction();

        $query = $pdo->prepare(
            'INSERT INTO utilisateur (pseudo, email, mot_de_passe_hash)
             VALUES (:username, :email, :hash)
             RETURNING id_utilisateur'
        );
        $query->execute([
            ':username' => $user->getUsername(),
            ':email' => $user->getEmail(),
            ':hash' => $user->getHashedPassword(),
        ]);
        $id = $query->fetchColumn();

        $query = $pdo->prepare('INSERT INTO profil (id_utilisateur) VALUES (:id)');
        $query->execute([':id' => $id]);

        $pdo->commit();
        redirect('/login.php?inscrit=1');

    } catch (InvalidArgumentException $e) {
        $err = $e->getMessage();
    } catch (PDOException $e) {
        if (isset($pdo) && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($e->getCode() === '23505') {
            $err = 'Ce pseudo ou cette adresse email est déjà utilisé.';
        } else {
            error_log('register: ' . $e->getMessage());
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
    <title>Inscription | Boogle!</title>
    <link rel="stylesheet" href="/assets/src/style.css">
</head>
<body>
    <?php include __DIR__.'/../includes/header.php';?>
    <main class="root auth-page">
        <h1 class="mf_title">Créer un compte</h1>

        <?php if ($err !== null): ?>
            <p class="error" role="alert"><?= e($err) ?></p>
        <?php endif; ?>

        <form method="post" action="/register.php" class="auth-form">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <label for="username">Pseudo</label>
            <input type="text" id="username" name="username" value="<?= e($username) ?>"
                   required minlength="3" maxlength="30" autocomplete="username">

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>"
                   required maxlength="255" autocomplete="email">

            <label for="password">Mot de passe (12 caractères minimum)</label>
            <input type="password" id="password" name="password"
                   required minlength="12" maxlength="72" autocomplete="new-password">

            <label for="password2">Confirmer le mot de passe</label>
            <input type="password" id="password2" name="password2"
                   required minlength="12" maxlength="72" autocomplete="new-password">

            <button type="submit">Créer mon compte</button>
        </form>

        <p><a href="/login.php">J'ai déjà un compte</a></p>
    </main>
    <?php include __DIR__.'/../includes/footer.php'; ?>
</body>
</html>