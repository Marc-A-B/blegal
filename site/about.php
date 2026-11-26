<?php
require __DIR__ . '/app/bootstrap.php';
$pageKey = 'about';
$current = 'about.php';
$hero = ['eyebrow' => 'About us', 'title' => 'Find out more about our firm', 'subtitle' => 'Private Law Specialists with an Array of Expertise.',
         'img' => 'office', 'widths' => [480, 800, 1104], 'ratio' => [1104, 496], 'alt' => ''];
$crumbs = [['About us', null]];
require __DIR__ . '/app/partials/header.php';
require __DIR__ . '/app/partials/page-hero.php';
$ap = $site['about_page'];
?>

<section class="section" aria-labelledby="story-title">
  <div class="container prose-layout">
    <div class="prose-layout__aside">
      <p class="eyebrow">Our story</p>
      <h2 id="story-title" class="h2">Assembled under the patronage of Me. Andre Bassil</h2>
    </div>
    <div class="prose">
      <p class="lead"><?= e($ap[0]) ?></p>
      <p><?= e($ap[1]) ?></p>
      <blockquote class="pullquote">
        <p>“From its offices facing the Court of Justice in Jounieh, the Firm serves individuals, multi-national corporations, and institutions in Lebanon and overseas.”</p>
      </blockquote>
      <p><?= e($ap[2]) ?></p>
    </div>
  </div>
</section>

<section class="section section--stone" aria-labelledby="values-title">
  <div class="container">
    <header class="section__header">
      <p class="eyebrow">Our standards</p>
      <h2 id="values-title" class="h2">Professional, efficient, and personal legal advice</h2>
    </header>
    <ul class="values values--grid">
      <?php foreach ($site['values'] as [$v, $t]): ?>
        <li><strong><?= e($v) ?></strong><span><?= e($t) ?></span></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="section" aria-labelledby="clients-title">
  <div class="container">
    <header class="section__header">
      <p class="eyebrow">Industries served</p>
      <h2 id="clients-title" class="h2">Who are our clients?</h2>
      <p class="section__intro">Each receiving the legal care tailored to their specific needs and requests.</p>
    </header>
    <div class="clients">
      <?php foreach ($site['clients'] as $c): ?>
        <section class="clients__col" aria-label="<?= e($c['title']) ?>">
          <h3 class="clients__title"><?= e($c['title']) ?></h3>
          <ul>
            <?php foreach ($c['items'] as $item): ?><li><?= e($item) ?></li><?php endforeach; ?>
          </ul>
        </section>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--tight" aria-labelledby="reg-title">
  <div class="container facts">
    <div class="facts__item">
      <h2 id="reg-title" class="facts__title">Registered Member</h2>
      <p><?= e($site['firm']['bar']) ?></p>
    </div>
    <div class="facts__item">
      <h2 class="facts__title">Partner in the Region</h2>
      <p><?= e($site['firm']['region']) ?></p>
    </div>
    <div class="facts__item">
      <h2 class="facts__title">Legal Team</h2>
      <p>A Team of Legal Professionals, All Under One Office. <a class="link-arrow" href="<?= e(url('team.php')) ?>">Meet the team</a></p>
    </div>
  </div>
</section>

<?php require __DIR__ . '/app/partials/cta.php'; ?>
<?php require __DIR__ . '/app/partials/footer.php'; ?>
