<?php
/**
 * Donetf Core Bootstrap
 * Loads settings, starts session, and includes the core helper files.
 */

define('DONETF_ROOT', dirname(__DIR__));

// Load .env settings into $_ENV
$envFile = DONETF_ROOT . '/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) {
            continue;
        }
        list($key, $val) = explode('=', $line, 2);
        $key = trim($key);
        $val = trim($val, " \t\n\r\0\x0B\"'");
        if ($key !== '' && !isset($_ENV[$key])) {
            $_ENV[$key] = $val;
        }
    }
}

// Load app config
$GLOBALS['DON_APP_CONFIG'] = require DONETF_ROOT . '/config/app.php';
date_default_timezone_set($GLOBALS['DON_APP_CONFIG']['timezone'] ?? 'Asia/Manila');

if (!empty($GLOBALS['DON_APP_CONFIG']['debug'])) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
}

// Start PHP session for browser requests
if (PHP_SAPI !== 'cli' && session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load core helpers
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Padala.php';
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/Layout.php';
require_once __DIR__ . '/MenuHelper.php';

/** Escape HTML safely */
function e($text): string
{
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

/** Read a setting from config/app.php */
function don_config(string $key, $default = null)
{
    return $GLOBALS['DON_APP_CONFIG'][$key] ?? $default;
}
