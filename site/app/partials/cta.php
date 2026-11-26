<?php
defined('BLEGAL') or exit;
/* Closing call-to-action band — the original "Contact us" slide, kept as the closing message. */
$f = $site['firm'];
?>
<section class="cta-band" aria-labelledby="cta-title">
  <div class="container cta-band__inner">
    <div>
      <p class="eyebrow eyebrow--light">Contact us</p>
      <h2 id="cta-title" class="cta-band__title">Visit us at our offices in Jounieh facing the Court of Justice.</h2>
      <p class="cta-band__text">Call to reserve an appointment, or send us a short description of your matter and a lawyer will get back to you.</p>
    </div>
    <div class="cta-band__actions">
      <a class="btn btn--light" href="<?= e(url('contact.php', ['topic' => 'consultation'], 'enquiry')) ?>"><?= e($site['ui']['cta_consult']) ?></a>
      <a class="btn btn--outline-light" href="<?= e(tel($f['phones'][0])) ?>">Call <?= e($f['phones'][0]) ?></a>
    </div>
  </div>
</section>
