<?php
defined('BLEGAL') or exit;
/**
 * Expects: $pageKey (string), $current (nav file, e.g. 'about.php'),
 * optional $metaTitle, $metaDesc, $canonicalPath, $schema (array of JSON-LD nodes), $ogImage.
 */
[$defTitle, $defDesc] = $site['meta'][$pageKey] ?? $site['meta']['home'];
$metaTitle     = $metaTitle ?? $defTitle;
$metaDesc      = $metaDesc ?? $defDesc;
$canonicalPath = $canonicalPath ?? ($current === 'index.php' ? '' : $current);
$ogImage       = $ogImage ?? 'assets/img/og-image.jpg';
$graph         = array_merge([org_schema()], $schema ?? []);
$f             = $site['firm'];
$ui            = $site['ui'];
?><!DOCTYPE html>
<html lang="<?= e($lang['code']) ?>" dir="<?= e($lang['dir']) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($metaTitle) ?></title>
<meta name="description" content="<?= e($metaDesc) ?>">
<link rel="canonical" href="<?= e(abs_url($canonicalPath)) ?>">
<meta name="robots" content="index, follow, max-image-preview:large">
<meta name="theme-color" content="#0b2540">
<meta property="og:type" content="website">
<meta property="og:site_name" content="bLEGAL Law Firm">
<meta property="og:locale" content="<?= e($lang['locale']) ?>">
<meta property="og:title" content="<?= e($metaTitle) ?>">
<meta property="og:description" content="<?= e($metaDesc) ?>">
<meta property="og:url" content="<?= e(abs_url($canonicalPath)) ?>">
<meta property="og:image" content="<?= e(abs_url($ogImage)) ?>">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="favicon.ico" sizes="any">
<link rel="preload" href="assets/fonts/inter-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="assets/fonts/cormorant-garamond-latin-500-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= asset('css/site.css') ?>">
<script src="<?= asset('js/site.js') ?>" defer></script>
<?= json_ld(['@context' => 'https://schema.org', '@graph' => $graph]) ?>
</head>
<body class="page-<?= e($pageKey) ?>">
<a class="skip-link" href="#main"><?= e($ui['skip']) ?></a>

<div class="topbar" role="region" aria-label="Contact details">
  <div class="container topbar__inner">
    <p class="topbar__note">Facing the Court of Justice, Jounieh — Lebanon</p>
    <ul class="topbar__links">
      <?php foreach ($f['phones'] as $p): ?>
        <li><a href="<?= e(tel($p)) ?>"><?= e($p) ?></a></li>
      <?php endforeach; ?>
      <li><a href="mailto:<?= e($f['email']) ?>"><?= e($f['email']) ?></a></li>
      <?php if (count($config['languages']) > 1): ?>
        <li class="topbar__lang">
          <?php foreach ($config['languages'] as $id => $l): ?>
            <a href="?l=<?= (int) $id ?>" hreflang="<?= e($l['code']) ?>"<?= $id === $langId ? ' aria-current="true"' : '' ?>><?= e($l['label']) ?></a>
          <?php endforeach; ?>
        </li>
      <?php endif; ?>
    </ul>
  </div>
</div>

<header class="site-header" data-header>
  <div class="container site-header__inner">
    <a class="brand" href="<?= e(url()) ?>" aria-label="bLEGAL Law Firm — home">
      <img src="assets/img/logo.png" width="167" height="75" alt="bLEGAL Law Firm">
    </a>

    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" data-nav-toggle>
      <span class="nav-toggle__bars" aria-hidden="true"></span>
      <span class="nav-toggle__label"><?= e($ui['menu']) ?></span>
    </button>

    <nav class="site-nav" id="site-nav" aria-label="Main" data-nav>
      <ul class="site-nav__list">
        <?php foreach ($site['nav'] as $item): if ($item['file'] === 'contact.php') continue; ?>
          <li><a href="<?= e(url($item['file'])) ?>"<?= $current === $item['file'] ? ' aria-current="page"' : '' ?>><?= e($item['label']) ?></a></li>
        <?php endforeach; ?>
        <li class="site-nav__contact"><a href="<?= e(url('contact.php')) ?>"<?= $current === 'contact.php' ? ' aria-current="page"' : '' ?>>Contact</a></li>
      </ul>
      <a class="btn btn--primary site-nav__cta" href="<?= e(url('contact.php', ['topic' => 'consultation'], 'enquiry')) ?>"><?= e($ui['cta_consult']) ?></a>
      <div class="site-nav__mobile-contact">
        <a href="<?= e(tel($f['phones'][0])) ?>"><?= e($f['phones'][0]) ?></a>
        <a href="mailto:<?= e($f['email']) ?>"><?= e($f['email']) ?></a>
      </div>
    </nav>
  </div>
</header>

<main id="main" tabindex="-1">
