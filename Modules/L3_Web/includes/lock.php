<?php
function counting_key(string $value): string
{
    $salt = env('SEL_APP');

    if ($salt === null || $salt === '') {
        $https = ($_SERVER['HTTPS'] ?? '') === 'on'
              || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
        if ($https) {
            throw new RuntimeException('La variable SEL_APP n\'est pas définie sur le serveur.');
        }
        $salt = 'SEL_DEV';
    }

    return hash_hmac('sha256', $value, $salt);
}

function client_ip(): string
{
    if (APP_ENV === 'production') {
        $forwarded = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '';
        $first = trim(explode(',', $forwarded)[0]);
        if (filter_var($first, FILTER_VALIDATE_IP)) {
            return $first;
        }
    }
    return $_SERVER['REMOTE_ADDR'] ?? '';
}

function is_locked(PDO $pdo, string $identifier): bool
{
    $pdo->exec("DELETE FROM tentative_connexion WHERE date_tentative < now() - interval '1 hour'");

    $query = $pdo->prepare(
        "SELECT COUNT(*) FROM tentative_connexion
         WHERE identifiant_hache = :key AND date_tentative > now() - interval '15 minutes'"
    );
    $query->execute([':key' => counting_key(strtolower($identifier))]);
    $byIdentifier = (int) $query->fetchColumn();

    $query = $pdo->prepare(
        "SELECT COUNT(*) FROM tentative_connexion
         WHERE ip_hachee = :key AND date_tentative > now() - interval '15 minutes'"
    );
    $query->execute([':key' => counting_key(client_ip())]);
    $byIp = (int) $query->fetchColumn();

    return $byIdentifier >= 5 || $byIp >= 20;
}

function record_failure(PDO $pdo, string $identifier): void
{
    $query = $pdo->prepare(
        'INSERT INTO tentative_connexion (identifiant_hache, ip_hachee) VALUES (:identifier, :ip)'
    );
    $query->execute([
        ':identifier' => counting_key(strtolower($identifier)),
        ':ip' => counting_key(client_ip()),
    ]);
}