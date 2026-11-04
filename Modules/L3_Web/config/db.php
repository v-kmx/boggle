<?php
declare(strict_types=1);

/**
 * Retourne LA connexion PostgreSQL (créée une seule fois par requête).
 */
function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $url = env('DATABASE_URL');
    if ($url !== null) {
        // Format des hébergeurs : postgresql://utilisateur:motdepasse@hote:5432/base
        $cnx_string = parse_url($url);
        $config = [
            'DB_HOST' => $cnx_string['host'] ?? 'localhost',
            'DB_PORT' => (string) ($cnx_string['port'] ?? 5432),
            'DB_NAME' => ltrim($cnx_string['path'] ?? '', '/'),
            'DB_USER' => urldecode($cnx_string['user'] ?? ''),
            'DB_PASS' => urldecode($cnx_string['pass'] ?? ''),
        ];
    } else {
        $config = [
            'DB_HOST' => env('DB_HOST', 'localhost'),
            'DB_PORT' => env('DB_PORT', '5432'),
            'DB_NAME' => env('DB_NAME', 'boggle'),
            'DB_USER' => env('DB_USER', 'boggle'),
            'DB_PASS' => env('DB_PASS', ''),
        ];
    }
    $config['DB_SSLMODE'] = env('DB_SSLMODE', APP_ENV === 'production' ? 'require' : 'prefer');
    $dsn = "pgsql:host={$config['DB_HOST']};port={$config['DB_PORT']};dbname={$config['DB_NAME']};sslmode={$config['DB_SSLMODE']}";

    try {
        $pdo = new PDO($dsn, $config['DB_USER'], $config['DB_PASS'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,   // vraies requêtes préparées (anti-injection SQL)
        ]);
    } catch (PDOException $e) {
        error_log('Could not connect to database : '.$e->getMessage());   // le détail va dans les journaux
        http_response_code(500);
        exit('Service currently unavailable. Please try later.');                    // message neutre pour le joueur
    }

    return $pdo;
}