<?php
require __DIR__ . '/app/bootstrap.php';
$pageKey = 'services';
$current = 'services.php';
$hero = ['eyebrow' => 'Expertise', 'title' => 'What we do best', 'subtitle' => 'Twelve areas of private law, handled by a team of legal professionals all under one office.',
         'img' => 'library-books', 'widths' => [640, 960, 1440, 1920, 2560], 'ratio' => [2671, 1200], 'alt' => ''];
$crumbs = [['Areas of Expertise', null]];
$schema = [[
    '@type' => 'ItemList', 'name' => 'Areas of Expertise',
    'itemListElement' => array_map(static fn ($a, $i) => [
        '@type' => 'ListItem', 'position' => $i + 1, 'name' => $a['title'], 'url' => abs_url('services.php#' . $a['slug']),
    ], $site['expertise'], array_keys($site['expertise'])),
]];
require __DIR__ . '/app/partials/header.php';
require __DIR__ . '/app/partials/page-hero.php';

$byGroup = [];
foreach ($site['expertise'] as $a) {
    $byGroup[$a['group']][] = $a;
}
?>

<div class="container xp-layout">
  <nav class="xp-toc" aria-label="Areas of expertise">
    <p class="xp-toc__title">On this page</p>
    <?php foreach ($site['expertise_groups'] as $gKey => $gLabel): ?>
      <p class="xp-toc__group"><?= e($gLabel) ?></p>
      <ul>
        <?php foreach ($byGroup[$gKey] as $a): ?>
          <li><a href="#<?= e($a['slug']) ?>"><?= e($a['title']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    <?php endforeach; ?>
    <a class="btn btn--primary btn--block" href="<?= e(url('contact.php', ['topic' => 'consultation'], 'enquiry')) ?>"><?= e($site['ui']['cta_consult']) ?></a>
  </nav>

  <div class="xp-content">
    <?php foreach ($site['expertise_groups'] as $gKey => $gLabel): ?>
      <section class="xp-group" aria-labelledby="g-<?= e($gKey) ?>">
        <h2 class="xp-group__title" id="g-<?= e($gKey) ?>"><?= e($gLabel) ?></h2>
        <?php foreach ($byGroup[$gKey] as $a): ?>
          <article class="xp-item" id="<?= e($a['slug']) ?>">
            <div class="xp-item__media">
              <?= picture($a['img'], [$a['w']], '', ['sizes' => '200px', 'ratio' => $a['w'] === 250 ? [250, 175] : [417, 295]]) ?>
            </div>
            <div class="xp-item__body">
              <h3 class="xp-item__title"><?= e($a['title']) ?></h3>
              <p><?= e($a['text']) ?></p>
              <a class="link-arrow" href="<?= e(url('contact.php', ['topic' => 'assistance', 'area' => $a['slug']], 'enquiry')) ?>">Discuss your matter<span class="visually-hidden"> — <?= e($a['title']) ?></span></a>
            </div>
          </article>
        <?php endforeach; ?>
      </section>
    <?php endforeach; ?>

    <section class="xp-note" aria-labelledby="also-title">
      <h2 id="also-title" class="h3">Also within our scope</h2>
      <p><?= e($site['about_home'][3]) ?></p>
    </section>
  </div>
</div>

<?php require __DIR__ . '/app/partials/cta.php'; ?>
<?php require __DIR__ . '/app/partials/footer.php'; ?>
