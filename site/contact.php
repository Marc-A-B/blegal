<?php
require __DIR__ . '/app/bootstrap.php';
require __DIR__ . '/app/contact-form.php';

$form = contact_form_handle($site, $config);
if (!headers_sent()) {
    header('Cache-Control: no-store');
}

$pageKey = 'contact';
$current = 'contact.php';
$hero = ['eyebrow' => 'Contact us', 'title' => 'Contact form and information', 'subtitle' => 'We are waiting to hear from you. Get in touch with us and book your appointment now.',
         'img' => 'building-night', 'widths' => [480, 900], 'ratio' => [900, 404], 'alt' => ''];
$crumbs = [['Contact', null]];
$f = $site['firm'];

// Pre-selection from links such as contact.php?topic=consultation&lawyer=anna-fahd&area=wakf
$old = $form['old'] + [
    'name' => '', 'email' => '', 'phone' => '', 'client_type' => '', 'message' => '', 'consent' => false,
    'topic'  => isset($_GET['topic'], $site['topics'][$_GET['topic']]) ? (string) $_GET['topic'] : 'consultation',
    'area'   => isset($_GET['area']) && expertise_by_slug((string) $_GET['area']) ? (string) $_GET['area'] : '',
    'lawyer' => isset($_GET['lawyer']) && lawyer_by_slug((string) $_GET['lawyer']) ? (string) $_GET['lawyer'] : '',
];
$err = $form['errors'];

/** Small helper for accessible field attributes. */
$invalid = static fn (string $k): string => isset($err[$k]) ? ' aria-invalid="true" aria-describedby="' . $k . '-error"' : '';
$errMsg  = static fn (string $k): string => isset($err[$k]) ? '<p class="field__error" id="' . $k . '-error">' . e($err[$k]) . '</p>' : '';

require __DIR__ . '/app/partials/header.php';
require __DIR__ . '/app/partials/page-hero.php';
?>

<section class="section" id="enquiry" aria-labelledby="form-title">
  <div class="container contact-layout">

    <div class="contact-form-wrap">
      <?php if ($form['state'] === 'sent'): ?>
        <div class="notice notice--success" role="status" tabindex="-1" data-autofocus>
          <h2 id="form-title" class="h3">Thank you — your message has been sent.</h2>
          <p>A member of the bLEGAL team will get back to you shortly. For urgent matters, please call <a href="<?= e(tel($f['phones'][0])) ?>"><?= e($f['phones'][0]) ?></a>.</p>
        </div>
      <?php else: ?>
        <p class="eyebrow">Send us a message</p>
        <h2 id="form-title" class="h2">Schedule a consultation or request legal assistance</h2>
        <p class="muted">Fields marked <span aria-hidden="true">*</span><span class="visually-hidden">with an asterisk</span> are required. Please do not send confidential documents through this form.</p>

        <?php if (!empty($err)): ?>
          <div class="notice notice--error" role="alert" tabindex="-1" data-autofocus>
            <?php if (isset($err['form'])): ?>
              <p><?= e($err['form']) ?></p>
            <?php else: ?>
              <p><strong>Please correct the <?= count($err) ?> field<?= count($err) > 1 ? 's' : '' ?> below.</strong></p>
            <?php endif; ?>
          </div>
        <?php endif; ?>

        <form class="form" method="post" action="<?= e(url('contact.php', [], 'enquiry')) ?>" novalidate>
          <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
          <input type="hidden" name="area" value="<?= e($old['area']) ?>">
          <div class="form__hp" aria-hidden="true">
            <label for="website">Leave this field empty</label>
            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
          </div>

          <div class="field field--full">
            <label for="topic">How can we help? <span aria-hidden="true">*</span></label>
            <select id="topic" name="topic" required<?= $invalid('topic') ?>>
              <?php foreach ($site['topics'] as $k => $label): ?>
                <option value="<?= e($k) ?>"<?= $old['topic'] === $k ? ' selected' : '' ?>><?= e($label) ?></option>
              <?php endforeach; ?>
            </select>
            <?= $errMsg('topic') ?>
          </div>

          <div class="field">
            <label for="name">Full name <span aria-hidden="true">*</span></label>
            <input type="text" id="name" name="name" autocomplete="name" required value="<?= e($old['name']) ?>"<?= $invalid('name') ?>>
            <?= $errMsg('name') ?>
          </div>

          <div class="field">
            <label for="email">Email <span aria-hidden="true">*</span></label>
            <input type="email" id="email" name="email" autocomplete="email" required value="<?= e($old['email']) ?>"<?= $invalid('email') ?>>
            <?= $errMsg('email') ?>
          </div>

          <div class="field">
            <label for="phone">Phone <span class="field__optional">(optional)</span></label>
            <input type="tel" id="phone" name="phone" autocomplete="tel" value="<?= e($old['phone']) ?>"<?= $invalid('phone') ?>>
            <?= $errMsg('phone') ?>
          </div>

          <div class="field">
            <label for="client_type">You are <span class="field__optional">(optional)</span></label>
            <select id="client_type" name="client_type">
              <option value="">Select…</option>
              <?php foreach ($site['client_types'] as $t): ?>
                <option<?= $old['client_type'] === $t ? ' selected' : '' ?>><?= e($t) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="field field--full">
            <label for="lawyer">Preferred lawyer <span class="field__optional">(optional)</span></label>
            <select id="lawyer" name="lawyer">
              <option value="">No preference</option>
              <?php foreach ($site['team'] as $m): ?>
                <option value="<?= e($m['slug']) ?>"<?= $old['lawyer'] === $m['slug'] ? ' selected' : '' ?>><?= e($m['name']) ?> — <?= e($m['role']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="field field--full">
            <label for="message">Your matter <span aria-hidden="true">*</span></label>
            <?php if ($old['area'] && ($a = expertise_by_slug($old['area']))): ?>
              <p class="field__hint" id="message-hint">Regarding: <?= e($a['title']) ?></p>
            <?php endif; ?>
            <textarea id="message" name="message" rows="6" required<?= $invalid('message') ?>><?= e($old['message']) ?></textarea>
            <?= $errMsg('message') ?>
          </div>

          <div class="field field--full field--check">
            <input type="checkbox" id="consent" name="consent" value="1" required<?= $old['consent'] ? ' checked' : '' ?><?= $invalid('consent') ?>>
            <label for="consent">I have read the <a href="<?= e(url('legal.php', [], 'privacy')) ?>">privacy notice</a> and understand that contacting the Firm does not by itself create a lawyer–client relationship. <span aria-hidden="true">*</span></label>
            <?= $errMsg('consent') ?>
          </div>

          <div class="field field--full">
            <button class="btn btn--primary btn--lg" type="submit">Send message</button>
          </div>
        </form>
      <?php endif; ?>
    </div>

    <div class="contact-card">
      <h2 id="info-title" class="contact-card__title">Contact Info</h2>
      <dl class="contact-card__list">
        <div><dt>Phone</dt><dd><?php foreach ($f['phones'] as $p): ?><a href="<?= e(tel($p)) ?>"><?= e($p) ?></a><br><?php endforeach; ?></dd></div>
        <div><dt>Mobile</dt><dd><a href="<?= e(tel($f['mobile'])) ?>"><?= e($f['mobile']) ?></a></dd></div>
        <div><dt>Email</dt><dd><a href="mailto:<?= e($f['email']) ?>"><?= e($f['email']) ?></a></dd></div>
        <div><dt>Address</dt><dd><?= e($f['address'][1]) ?><br><?= e($f['address'][2]) ?><br><?= e($f['address'][3]) ?></dd></div>
      </dl>
      <p class="contact-card__note">Visit us at our offices in Jounieh facing the Court of Justice. Call to reserve an appointment.</p>
    </div>
  </div>
</section>

<section class="section section--stone" aria-labelledby="map-title">
  <div class="container">
    <header class="section__header section__header--row">
      <div>
        <p class="eyebrow">Our location</p>
        <h2 id="map-title" class="h2">Adlieh Street, facing the Court of Justice</h2>
      </div>
      <a class="btn btn--ghost" href="<?= e($f['maps_url']) ?>" target="_blank" rel="noopener">Open in Google Maps<span class="visually-hidden"> (new tab)</span></a>
    </header>
    <!-- Map facade: the Google iframe (~600 KB) only loads on request — faster pages, no third-party cookies by default. -->
    <div class="map-facade" data-map-src="<?= e($f['map_embed']) ?>">
      <?= picture('building-dusk', [480, 900], '', ['sizes' => '(min-width: 1200px) 1140px, 100vw', 'ratio' => [900, 404], 'class' => 'map-facade__img']) ?>
      <button class="btn btn--light map-facade__btn" type="button" data-map-load>Show interactive map</button>
      <p class="map-facade__note">Loading the map connects to Google Maps.</p>
    </div>
  </div>
</section>

<?php require __DIR__ . '/app/partials/footer.php'; ?>
