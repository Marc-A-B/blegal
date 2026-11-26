<?php
defined('BLEGAL') or exit;
/**
 * Inner-page banner (replaces the single-image Nivo slider on inner pages;
 * keeps the original page captions).
 * Expects: $hero = ['eyebrow', 'title', 'subtitle', 'img' => slug, 'widths' => [], 'ratio' => [w,h], 'alt'],
 *          optional $crumbs = [[label, href|null], ...]
 */
$crumbs = $crumbs ?? [];
?>
<section class="page-hero" aria-labelledby="page-title">
  <div class="page-hero__media">
    <?= picture($hero['img'], $hero['widths'], $hero['alt'] ?? '', ['sizes' => '100vw', 'loading' => 'eager', 'priority' => true, 'ratio' => $hero['ratio']]) ?>
  </div>
  <div class="container page-hero__content">
    <?php if ($crumbs): ?>
      <nav class="breadcrumbs" aria-label="Breadcrumb">
        <ol>
          <li><a href="<?= e(url()) ?>">Home</a></li>
          <?php foreach ($crumbs as [$label, $href]): ?>
            <li><?php if ($href): ?><a href="<?= e($href) ?>"><?= e($label) ?></a><?php else: ?><span aria-current="page"><?= e($label) ?></span><?php endif; ?></li>
          <?php endforeach; ?>
        </ol>
      </nav>
    <?php endif; ?>
    <p class="eyebrow eyebrow--light"><?= e($hero['eyebrow']) ?></p>
    <h1 id="page-title" class="page-hero__title"><?= e($hero['title']) ?></h1>
    <?php if (!empty($hero['subtitle'])): ?><p class="page-hero__lead"><?= e($hero['subtitle']) ?></p><?php endif; ?>
  </div>
</section>
