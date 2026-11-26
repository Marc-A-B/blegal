<?php
/**
 * bLEGAL website — shared bootstrap.
 *
 * Every public page (index.php, about.php, team.php, ...) starts with:
 *     require __DIR__ . '/app/bootstrap.php';
 *
 * Same URL structure as the original site (index.php?l=1 ...), so existing
 * links, bookmarks and business cards keep working.
 */
declare(strict_types=1);

define('BLEGAL', true);

$config = require __DIR__ . '/config.php';

/* ---------------------------------------------------------------------------
 * Error handling: never leak paths or stack traces in production.
 * ------------------------------------------------------------------------- */
ini_set('display_errors', $config['debug'] ? '1' : '0');
error_reporting(E_ALL);

/* ---------------------------------------------------------------------------
 * Language — the original site uses ?l=1 for English. We keep that contract.
 * ------------------------------------------------------------------------- */
$langId = isset($_GET['l']) && ctype_digit((string) $_GET['l']) ? (int) $_GET['l'] : $config['default_lang_id'];
if (!isset($config['languages'][$langId])) {
    $langId = $config['default_lang_id'];
}
$lang = $config['languages'][$langId];          // ['code' => 'en', 'dir' => 'ltr', 'label' => 'EN']
$site = require __DIR__ . '/content/' . $lang['code'] . '.php';

/* ---------------------------------------------------------------------------
 * Security headers (also set for static files in .htaccess).
 * ------------------------------------------------------------------------- */
if (!headers_sent()) {
    header_remove('X-Powered-By');
    header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self'; script-src 'self'; font-src 'self'; frame-src https://www.google.com; form-action 'self'; frame-ancestors 'self'; base-uri 'self'; object-src 'none'" . ($config['force_https'] ? '; upgrade-insecure-requests' : ''));
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=(), interest-cohort=()');
    header('X-Frame-Options: SAMEORIGIN');
    if ($config['force_https']) {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }
}

require __DIR__ . '/helpers.php';
