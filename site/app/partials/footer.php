<?php
defined('BLEGAL') or exit;
$f  = $site['firm'];
$ui = $site['ui'];
?>
</main>

<footer class="site-footer">
  <div class="container site-footer__grid">
    <div class="site-footer__brand">
      <img src="assets/img/logo-white.png" width="167" height="75" alt="bLEGAL Law Firm" loading="lazy">
      <p>Private Law Specialists with an Array of Expertise — serving individuals, multi-national corporations, and institutions in Lebanon and overseas.</p>
      <a class="btn btn--light" href="<?= e(url('contact.php', ['topic' => 'consultation'], 'enquiry')) ?>"><?= e($ui['cta_consult']) ?></a>
    </div>

    <div>
      <h2 class="site-footer__heading">Address</h2>
      <address>
        <strong><?= e($f['address'][0]) ?></strong><br>
        <?= e($f['address'][1]) ?><br>
        <?= e($f['address'][2]) ?><br>
        <?= e($f['address'][3]) ?>
      </address>
      <p><a class="link-arrow" href="<?= e($f['maps_url']) ?>" rel="noopener" target="_blank">Get directions<span class="visually-hidden"> (opens Google Maps in a new tab)</span></a></p>
    </div>

    <div>
      <h2 class="site-footer__heading">Contact</h2>
      <ul class="site-footer__list">
        <?php foreach ($f['phones'] as $p): ?>
          <li><span class="site-footer__label">Tel.</span> <a href="<?= e(tel($p)) ?>"><?= e($p) ?></a></li>
        <?php endforeach; ?>
        <li><span class="site-footer__label">Mob.</span> <a href="<?= e(tel($f['mobile'])) ?>"><?= e($f['mobile']) ?></a></li>
        <li><span class="site-footer__label">Email</span> <a href="mailto:<?= e($f['email']) ?>"><?= e($f['email']) ?></a></li>
      </ul>
    </div>

    <div>
      <h2 class="site-footer__heading">Registered Member</h2>
      <p><?= e($f['bar']) ?></p>
      <h2 class="site-footer__heading">Partner in the Region</h2>
      <p><?= e($f['region']) ?></p>
    </div>
  </div>

  <div class="container site-footer__bottom">
    <nav aria-label="Footer">
      <ul>
        <?php foreach ($site['nav'] as $item): ?>
          <li><a href="<?= e(url($item['file'])) ?>"><?= e($item['label']) ?></a></li>
        <?php endforeach; ?>
        <li><a href="<?= e(url('legal.php')) ?>">Legal Notice &amp; Privacy</a></li>
      </ul>
    </nav>
    <p>&copy; <?= date('Y') ?> bLEGAL Law Firm. All rights reserved.</p>
  </div>
</footer>
</body>
</html>
