<?php
/* Individual attorney profile — lawyer.php?id=andre-bassil (NEW page; content from team.php). */
require __DIR__ . '/app/bootstrap.php';

$id = isset($_GET['id']) ? (string) $_GET['id'] : '';
$m  = preg_match('/^[a-z0-9-]{1,60}$/', $id) ? lawyer_by_slug($id) : null;
if (!$m) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$pageKey       = 'team';
$current       = 'team.php';
$metaTitle     = $m['name'] . ' — ' . $m['role'] . ' | bLEGAL Law Firm';
$metaDesc      = $m['lead'] . ' ' . $site['firm']['bar'];
$canonicalPath = 'lawyer.php?id=' . $m['slug'];
$ogImage       = 'assets/img/' . $m['photo'] . '-500.jpg';
$person = [
    '@type' => 'Person', 'name' => $m['name'], 'jobTitle' => $m['role'],
    'image' => abs_url($ogImage), 'url' => abs_url($canonicalPath),
    'worksFor' => ['@id' => abs_url('#firm')],
    'memberOf' => ['@type' => 'Organization', 'name' => 'Beirut Bar Association'],
    'knowsAbout' => $m['focus'],
];
$schema = [$person, [
    '@type' => 'BreadcrumbList', 'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => abs_url()],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Our Team', 'item' => abs_url('team.php')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $m['name']],
    ],
]];
$f = $site['firm'];
require __DIR__ . '/app/partials/header.php';

// Neighbouring profiles for "next lawyer" navigation.
$slugs = array_column($site['team'], 'slug');
$pos   = array_search($m['slug'], $slugs, true);
$next  = $site['team'][($pos + 1) % count($slugs)];
?>

<section class="profile-hero" aria-labelledby="page-title">
  <div class="container profile-hero__grid">
    <div class="profile-hero__text">
      <nav class="breadcrumbs breadcrumbs--dark" aria-label="Breadcrumb">
        <ol>
          <li><a href="<?= e(url()) ?>">Home</a></li>
          <li><a href="<?= e(url('team.php')) ?>">Our Team</a></li>
          <li><span aria-current="page"><?= e($m['name']) ?></span></li>
        </ol>
      </nav>
      <p class="eyebrow"><?= e($m['role']) ?></p>
      <h1 id="page-title" class="profile-hero__name"><?= e($m['name']) ?></h1>
      <p class="profile-hero__lead"><?= e($m['lead']) ?></p>
      <div class="inline-actions">
        <a class="btn btn--primary" href="<?= e(url('contact.php', ['topic' => 'consultation', 'lawyer' => $m['slug']], 'enquiry')) ?>">Contact <?= e(explode(' ', $m['name'])[0]) ?></a>
        <a class="btn btn--ghost" href="<?= e(tel($f['phones'][0])) ?>">Call the office</a>
      </div>
    </div>
    <figure class="profile-hero__photo">
      <?= picture($m['photo'], [320, 500], $m['name'] . ', ' . $m['role'] . ' at bLEGAL', ['sizes' => '(min-width: 960px) 420px, 100vw', 'loading' => 'eager', 'priority' => true, 'ratio' => [500, 464]]) ?>
    </figure>
  </div>
</section>

<section class="section">
  <div class="container profile">
    <div class="profile__main prose">
      <h2 class="h3">Profile</h2>
      <?php foreach ($m['bio'] as $p): ?><p><?= e($p) ?></p><?php endforeach; ?>

      <?php if (!empty($m['matters'])): ?>
        <h2 class="h3">Representative experience</h2>
        <ul><?php foreach ($m['matters'] as $x): ?><li><?= e($x) ?></li><?php endforeach; ?></ul>
      <?php endif; ?>

      <?php if (!empty($m['publications'])): ?>
        <h2 class="h3">Publications</h2>
        <ul><?php foreach ($m['publications'] as $x): ?><li><?= e($x) ?></li><?php endforeach; ?></ul>
      <?php endif; ?>
    </div>

    <aside class="profile__aside" aria-label="At a glance">
      <dl class="glance">
        <div><dt>Position</dt><dd><?= e($m['role']) ?></dd></div>
        <div><dt>Focus</dt><dd><ul class="tags tags--small"><?php foreach ($m['focus'] as $t): ?><li><span><?= e($t) ?></span></li><?php endforeach; ?></ul></dd></div>
        <?php if ($m['education']): ?>
          <div><dt>Education</dt><dd><ul class="plain"><?php foreach ($m['education'] as $ed): ?><li><?= e($ed) ?></li><?php endforeach; ?></ul></dd></div>
        <?php endif; ?>
        <div><dt>Bar admission</dt><dd>Beirut Bar Association</dd></div>
        <div><dt>Office</dt><dd>Jounieh, Lebanon</dd></div>
        <div><dt>Contact</dt><dd><a href="<?= e(tel($f['phones'][0])) ?>"><?= e($f['phones'][0]) ?></a><br><a href="mailto:<?= e($f['email']) ?>"><?= e($f['email']) ?></a></dd></div>
      </dl>
    </aside>
  </div>
</section>

<section class="section section--stone section--tight">
  <div class="container join-row">
    <a class="link-arrow" href="<?= e(url('team.php')) ?>">Back to the team</a>
    <a class="link-arrow" href="<?= e(url('lawyer.php', ['id' => $next['slug']])) ?>">Next: <?= e($next['name']) ?></a>
  </div>
</section>

<?php require __DIR__ . '/app/partials/cta.php'; ?>
<?php require __DIR__ . '/app/partials/footer.php'; ?>
