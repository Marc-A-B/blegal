<?php
require __DIR__ . '/app/bootstrap.php';
$pageKey = 'home';
$current = 'index.php';
$f  = $site['firm'];
$ui = $site['ui'];
$s  = $site['slides'];
require __DIR__ . '/app/partials/header.php';
?>

<!-- HERO — replaces the 7-image Nivo slider; its captions become the headline, subline and proof points. -->
<section class="hero" aria-labelledby="hero-title">
  <div class="hero__media">
    <?= picture('team-library', [640, 960, 1440, 1920, 2560], 'The bLEGAL legal team in the firm\'s library in Jounieh', ['sizes' => '100vw', 'loading' => 'eager', 'priority' => true, 'ratio' => [2671, 1200]]) ?>
  </div>
  <div class="container hero__content">
    <p class="eyebrow eyebrow--light">bLEGAL Law Firm · Jounieh, Lebanon</p>
    <h1 id="hero-title" class="hero__title"><?= e($s[0][0]) ?> <em><?= e($s[0][1]) ?></em></h1>
    <p class="hero__lead"><?= e($s[1][0]) ?> — <?= e(lcfirst($s[1][1])) ?>.</p>
    <div class="hero__actions">
      <a class="btn btn--primary btn--lg" href="<?= e(url('contact.php', ['topic' => 'consultation'], 'enquiry')) ?>"><?= e($ui['cta_consult']) ?></a>
      <a class="btn btn--outline-light btn--lg" href="<?= e(url('services.php')) ?>">Explore our expertise</a>
    </div>
  </div>
</section>

<!-- PROOF STRIP — facts already stated on the original site -->
<section class="proof" aria-label="Why bLEGAL">
  <div class="container">
    <ul class="proof__list">
      <li><strong>Beirut Bar Association</strong><span>All members officially registered</span></li>
      <li><strong>Facing the Court of Justice</strong><span>In the heart of Keserwan, Jounieh</span></li>
      <li><strong>Lebanon &amp; overseas</strong><span>Individuals, multi-nationals &amp; institutions</span></li>
      <li><strong>MENA network</strong><span>Strong connections with legal offices across the region</span></li>
    </ul>
  </div>
</section>

<!-- ABOUT THE FIRM — original homepage text -->
<section class="section" aria-labelledby="about-title">
  <div class="container split">
    <div class="split__text">
      <p class="eyebrow">About the Firm</p>
      <h2 id="about-title" class="h2"><?= e($s[3][0]) ?>, <?= e(lcfirst($s[3][1])) ?></h2>
      <p class="lead"><?= e($site['about_home'][0]) ?></p>
      <p><?= e($site['about_home'][1]) ?></p>
      <p><?= e($site['about_home'][2]) ?></p>
      <a class="link-arrow" href="<?= e(url('about.php')) ?>">More about the Firm</a>
    </div>
    <div class="split__media">
      <figure class="framed">
        <?= picture('office', [480, 800, 1104], 'Managing partner\'s office at bLEGAL, Jounieh', ['sizes' => '(min-width: 960px) 45vw, 100vw', 'ratio' => [1104, 496]]) ?>
      </figure>
      <ul class="values">
        <?php foreach ($site['values'] as [$v, $t]): ?>
          <li><strong><?= e($v) ?></strong><span><?= e($t) ?></span></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>

<!-- CLIENT JOURNEYS -->
<section class="section section--stone" aria-labelledby="journeys-title">
  <div class="container">
    <header class="section__header">
      <p class="eyebrow">How can we help?</p>
      <h2 id="journeys-title" class="h2"><?= e($s[5][0]) ?>, <?= e(lcfirst($s[5][1])) ?></h2>
      <p class="section__intro">Choose the situation closest to yours to see the areas of law we handle and the quickest way to reach a lawyer.</p>
    </header>
    <div class="journeys">
      <?php foreach ($site['journeys'] as $j): ?>
        <article class="journey">
          <h3 class="journey__title"><?= e($j['title']) ?></h3>
          <p><?= e($j['text']) ?></p>
          <ul class="tags">
            <?php foreach ($j['areas'] as $slug): $a = expertise_by_slug($slug); ?>
              <li><a href="<?= e(url('services.php', [], $a['slug'])) ?>"><?= e($a['title']) ?></a></li>
            <?php endforeach; ?>
          </ul>
          <a class="link-arrow" href="<?= e(url('contact.php', ['topic' => $j['cta'][1]], 'enquiry')) ?>"><?= e($j['cta'][0]) ?></a>
        </article>
      <?php endforeach; ?>
      <article class="journey journey--dark">
        <h3 class="journey__title">Join our team</h3>
        <p>Lawyers and trainee lawyers who share our standards of intelligence, ethics, adaptability and efficiency.</p>
        <a class="link-arrow link-arrow--light" href="<?= e(url('careers.php')) ?>">Careers at bLEGAL</a>
      </article>
    </div>
  </div>
</section>

<!-- AREAS OF EXPERTISE -->
<section class="section" aria-labelledby="xp-title">
  <div class="container">
    <header class="section__header section__header--row">
      <div>
        <p class="eyebrow">Areas of Expertise</p>
        <h2 id="xp-title" class="h2">What we do best</h2>
      </div>
      <a class="btn btn--ghost" href="<?= e(url('services.php')) ?>"><?= e($ui['all_expertise']) ?></a>
    </header>
    <ul class="xp-index">
      <?php foreach ($site['expertise'] as $i => $a): ?>
        <li>
          <a href="<?= e(url('services.php', [], $a['slug'])) ?>">
            <span class="xp-index__num"><?= sprintf('%02d', $i + 1) ?></span>
            <span class="xp-index__title"><?= e($a['title']) ?></span>
            <span class="xp-index__group"><?= e($site['expertise_groups'][$a['group']]) ?></span>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<!-- TEAM -->
<section class="section section--navy" aria-labelledby="team-title">
  <div class="container">
    <header class="section__header section__header--row">
      <div>
        <p class="eyebrow eyebrow--light">Legal Team</p>
        <h2 id="team-title" class="h2">Who are you working with?</h2>
      </div>
      <a class="btn btn--outline-light" href="<?= e(url('team.php')) ?>"><?= e($ui['meet_team']) ?></a>
    </header>
    <ul class="team-strip">
      <?php foreach ($site['team'] as $m): ?>
        <li>
          <a class="team-strip__card" href="<?= e(url('lawyer.php', ['id' => $m['slug']])) ?>">
            <?= picture($m['photo'], [320, 500], $m['name'], ['sizes' => '(min-width: 1100px) 220px, (min-width: 640px) 30vw, 45vw', 'ratio' => [500, 464]]) ?>
            <span class="team-strip__name"><?= e($m['name']) ?></span>
            <span class="team-strip__role"><?= e($m['role']) ?></span>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<!-- LOCATION -->
<section class="section" aria-labelledby="loc-title">
  <div class="container split split--reverse">
    <div class="split__media">
      <figure class="framed">
        <?= picture('building-dusk', [480, 900], 'The Business Center building on Adlieh Street, Jounieh, at dusk', ['sizes' => '(min-width: 960px) 45vw, 100vw', 'ratio' => [900, 404]]) ?>
      </figure>
    </div>
    <div class="split__text">
      <p class="eyebrow">Our offices</p>
      <h2 id="loc-title" class="h2"><?= e($s[2][0]) ?>, <?= e($s[2][1]) ?></h2>
      <address class="address-block">
        <strong><?= e($f['address'][0]) ?></strong><br>
        <?= e($f['address'][1]) ?>, <?= e($f['address'][2]) ?><br>
        <?= e($f['address'][3]) ?>
      </address>
      <div class="inline-actions">
        <a class="btn btn--primary" href="<?= e(url('contact.php', [], 'enquiry')) ?>"><?= e($ui['cta_contact']) ?></a>
        <a class="link-arrow" href="<?= e($f['maps_url']) ?>" target="_blank" rel="noopener">Get directions<span class="visually-hidden"> (opens Google Maps in a new tab)</span></a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/app/partials/cta.php'; ?>
<?php require __DIR__ . '/app/partials/footer.php'; ?>
