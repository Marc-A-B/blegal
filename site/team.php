<?php
require __DIR__ . '/app/bootstrap.php';
$pageKey = 'team';
$current = 'team.php';
$hero = ['eyebrow' => 'Legal Team', 'title' => 'Who are you working with?', 'subtitle' => 'A Team of Legal Professionals, All Under One Office.',
         'img' => 'lawyers-library', 'widths' => [640, 960, 1440, 1920, 2560], 'ratio' => [2671, 1200], 'alt' => ''];
$crumbs = [['Our Team', null]];
$schema = array_map(static fn ($m) => [
    '@type' => 'Person', 'name' => $m['name'], 'jobTitle' => $m['role'],
    'url' => abs_url('lawyer.php?id=' . $m['slug']),
    'worksFor' => ['@id' => abs_url('#firm')],
], $site['team']);
require __DIR__ . '/app/partials/header.php';
require __DIR__ . '/app/partials/page-hero.php';
?>

<section class="section" aria-labelledby="team-title">
  <div class="container">
    <header class="section__header">
      <p class="eyebrow">Who we are</p>
      <h2 id="team-title" class="h2">Our lawyers</h2>
      <p class="section__intro"><?= e($site['firm']['bar']) ?></p>
    </header>

    <ul class="lawyer-grid">
      <?php foreach ($site['team'] as $m): $href = url('lawyer.php', ['id' => $m['slug']]); ?>
        <li class="lawyer-card">
          <a class="lawyer-card__photo" href="<?= e($href) ?>" tabindex="-1" aria-hidden="true">
            <?= picture($m['photo'], [320, 500], '', ['sizes' => '(min-width: 1100px) 340px, (min-width: 640px) 45vw, 100vw', 'ratio' => [500, 464]]) ?>
          </a>
          <div class="lawyer-card__body">
            <p class="lawyer-card__role"><?= e($m['role']) ?></p>
            <h3 class="lawyer-card__name"><a href="<?= e($href) ?>"><?= e($m['name']) ?></a></h3>
            <p class="lawyer-card__lead"><?= e($m['lead']) ?></p>
            <ul class="tags tags--small">
              <?php foreach (array_slice($m['focus'], 0, 3) as $tag): ?><li><span><?= e($tag) ?></span></li><?php endforeach; ?>
            </ul>
            <a class="link-arrow" href="<?= e($href) ?>"><?= e($site['ui']['read_profile']) ?><span class="visually-hidden">: <?= e($m['name']) ?></span></a>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="section section--stone section--tight">
  <div class="container join-row">
    <div>
      <h2 class="h3">Interested in joining the bLEGAL team?</h2>
      <p>We welcome applications from lawyers and trainee lawyers.</p>
    </div>
    <a class="btn btn--ghost" href="<?= e(url('careers.php')) ?>">Careers</a>
  </div>
</section>

<?php require __DIR__ . '/app/partials/cta.php'; ?>
<?php require __DIR__ . '/app/partials/footer.php'; ?>
