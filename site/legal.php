<?php
/* Legal notice & privacy — NEW page. Template wording to be reviewed and approved by the Firm. */
require __DIR__ . '/app/bootstrap.php';
$pageKey = 'legal';
$current = 'legal.php';
$f = $site['firm'];
require __DIR__ . '/app/partials/header.php';
?>
<section class="section section--first">
  <div class="container prose prose--narrow">
    <nav class="breadcrumbs breadcrumbs--dark" aria-label="Breadcrumb"><ol><li><a href="<?= e(url()) ?>">Home</a></li><li><span aria-current="page">Legal Notice &amp; Privacy</span></li></ol></nav>
    <h1 class="h1">Legal Notice &amp; Privacy</h1>

    <h2 id="notice" class="h3">Legal notice</h2>
    <p>This website is published by bLEGAL Law Firm, <?= e(implode(', ', array_slice($f['address'], 1))) ?>. Telephone <?= e($f['phones'][0]) ?>, email <a href="mailto:<?= e($f['email']) ?>"><?= e($f['email']) ?></a>.</p>
    <p><?= e($f['bar']) ?></p>

    <h2 id="disclaimer" class="h3">Disclaimer</h2>
    <p>The content of this website is provided for general information only and does not constitute legal advice. No lawyer–client relationship is created by consulting this website or by contacting the Firm through it. You should not act on any information on this website without seeking specific legal advice.</p>

    <h2 id="privacy" class="h3">Privacy notice</h2>
    <p>When you contact us through the website form, we receive the information you provide (name, email, phone, enquiry details). We use it only to answer your enquiry and, where relevant, to assess a possible engagement. It is sent by email to the Firm and is not stored in a database on the web server, and it is not shared with third parties for marketing.</p>
    <p>Please do not send confidential or sensitive documents through the website form; we will arrange a secure channel once we have spoken.</p>
    <p>You may ask us at any time to access, correct, or delete the personal data you sent us by writing to <a href="mailto:<?= e($f['email']) ?>"><?= e($f['email']) ?></a>.</p>

    <h2 id="cookies" class="h3">Cookies</h2>
    <p>This website does not use advertising or analytics cookies. The contact page sets a single, strictly necessary session cookie to protect the form against abuse. The map on the contact page is only loaded from Google Maps if you choose to display it.</p>
  </div>
</section>
<?php require __DIR__ . '/app/partials/footer.php'; ?>
