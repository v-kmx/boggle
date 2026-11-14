<?php
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function check_csrf(): void
{
    $awaiting = $_SESSION['csrf'] ?? '';
    $received = $_POST['csrf'] ?? '';

    if ($awaiting === '' || !is_string($received) || !hash_equals($awaiting, $received)) {
        http_response_code(403);
        exit('Request Denied.');
    }
}
function redirect(string $path): never
{
    header('Location: '.$path);
    exit;
}

function is_logged_in(): bool
{
    return !empty($_SESSION['user_id']);
}

function require_login(): void
{
    if (!is_logged_in()) {
        redirect('/login.php');
    }
}

?>