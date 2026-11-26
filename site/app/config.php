<?php
defined('BLEGAL') or exit;

/*
 * Site configuration. Values can be overridden per server by creating
 * app/config.local.php that returns an array (it is git-ignored).
 */
$config = [
    'base_url'        => 'https://blegal.me',
    'debug'           => false,
    'force_https'     => true,

    // Language ids mirror the original site's ?l= parameter.
    // To add French or Arabic later: create app/content/fr.php (or ar.php)
    // and register it here, e.g. 2 => ['code' => 'fr', 'dir' => 'ltr', 'label' => 'FR'],
    //                             3 => ['code' => 'ar', 'dir' => 'rtl', 'label' => 'ع'].
    'default_lang_id' => 1,
    'languages'       => [
        1 => ['code' => 'en', 'dir' => 'ltr', 'label' => 'EN', 'locale' => 'en_US'],
    ],

    // Contact form
    'mail_to'         => 'info@blegal.me',
    'mail_from'       => 'website@blegal.me',   // must be a mailbox on the blegal.me domain (SPF/DKIM)
    'mail_subject'    => 'Website enquiry',
];

$local = __DIR__ . '/config.local.php';
if (is_file($local)) {
    $config = array_replace($config, require $local);
}

return $config;
