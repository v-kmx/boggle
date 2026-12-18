<header>
    <a href="<?= is_logged_in() ? '/main.php' : '/' ?>" class="icon">
        <img src="/assets/img/icon.png" alt="BOOGLE!">
    </a>
    <?php if (is_logged_in()): ?>
        <nav>
            <span><?= e($_SESSION['username'] ?? '') ?></span>
            <a href="/profile.php" class="profile_btn">
                <img src="/assets/img/defaultAvatar.png" alt="Profile">
            </a>
            <form action="/logout.php" method="post">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <button type="submit" class="logout_btn">Déconnexion</button>
            </form>
        </nav>
    <?php else: ?>
        <nav>
            <a href="/login.php" class="login_btn">Connexion</a>
            <a href="/register.php" class="register_btn">Créer un compte</a>
        </nav>
    <?php endif; ?>
</header>