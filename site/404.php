<?php
if (!defined('BLEGAL')) {
    require __DIR__ . '/app/bootstrap.php';
    http_response_code(404);
}
$pageKey   = 'home';
$current   = '404';
$metaTitle = 'Page not found | bLEGAL Law Firm';
$metaDesc  = 'The page you are looking for could not be found.';
require __DIR__ . '/app/partials/header.php';
?>
<section class="section section--first">
  <div class="container prose prose--narrow">
    <p class="eyebrow">Error 404</p>
    <h1 class="h1">This page could not be found</h1>
    <p class="lead">The page may have moved. You can find everything from the links below.</p>
    <ul class="checklist">
      <?php foreach ($site['nav'] as $item): ?>
        <li><a href="<?= e(url($item['file'])) ?>"><?= e($item['label']) ?></a></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
<?php require __DIR__ . '/app/partials/footer.php'; ?>
