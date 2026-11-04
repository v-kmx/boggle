<?php
$env_path = dirname(__DIR__).'/.env';

function env(string $key, ?string $default = null): ?string {
    $value = getenv($key);
    return ($value === false || $value === '') ? $default : $value;
}

if (is_file($env_path)) {
    foreach (file($env_path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) {
            continue;
        }
        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        if (!env($key)) {
            putenv($key.'='.trim($value, " \t\"'"));
        }
    }
}

define('APP_ENV', env('APP_ENV', 'development'));          // development | production
define('APP_URL', rtrim(env('APP_URL', 'http://localhost:8000'), '/'));

ini_set('display_errors', APP_ENV === 'production' ? '0' : '1');
error_reporting(E_ALL);