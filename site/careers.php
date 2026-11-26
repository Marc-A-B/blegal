<?php
/* Careers — NEW page. All copy here is proposed and awaits partner approval (see docs/CONTENT-CHANGES.md). */
require __DIR__ . '/app/bootstrap.php';
$pageKey = 'careers';
$current = 'careers.php';
$hero = ['eyebrow' => 'Careers', 'title' => 'Join the bLEGAL team', 'subtitle' => 'A Team of Legal Professionals, All Under One Office.',
         'img' => 'extended-team', 'widths' => [480, 900], 'ratio' => [900, 404], 'alt' => ''];
$crumbs = [['Careers', null]];
$f = $site['firm'];
require __DIR__ . '/app/partials/header.php';
require __DIR__ . '/app/partials/page-hero.php';
?>

<section class="section" aria-labelledby="why-title">
  <div class="container prose-layout">
    <div class="prose-layout__aside">
      <p class="eyebrow">Working with us</p>
      <h2 id="why-title" class="h2">What we look for</h2>
    </div>
    <div class="prose">
      <p class="lead">The bLEGAL team is sought for its intelligence, high ethical standards, adaptability, efficiency, and specialized advice. We look for the same qualities in the people who join us.</p>
      <p>From our offices facing the Court of Justice in Jounieh, our lawyers work across a wide scope of private law — from business and corporate matters to real estate, inheritance, labor, Wakf and educational institutions — for individuals, multi-national corporations, and institutions in Lebanon and overseas.</p>
      <ul class="checklist">
        <li>Lawyers registered with the Beirut Bar Association</li>
        <li>Trainee lawyers (stagiaires) completing their Bar training</li>
        <li>Law students seeking an internship</li>
      </ul>
    </div>
  </div>
</section>

<section class="section section--stone" aria-labelledby="apply-title">
  <div class="container steps-wrap">
    <header class="section__header">
      <p class="eyebrow">How to apply</p>
      <h2 id="apply-title" class="h2">We welcome spontaneous applications</h2>
    </header>
    <ol class="steps">
      <li><strong>Prepare your CV</strong><span>Include your education, Bar status, languages and areas of interest.</span></li>
      <li><strong>Write a short cover letter</strong><span>Tell us which areas of practice interest you and why.</span></li>
      <li><strong>Send your application</strong><span>Email <a href="mailto:<?= e($f['email']) ?>?subject=Application"><?= e($f['email']) ?></a> with the subject “Application — [position]”.</span></li>
    </ol>
    <div class="inline-actions">
      <a class="btn btn--primary" href="mailto:<?= e($f['email']) ?>?subject=Application">Email your application</a>
      <a class="btn btn--ghost" href="<?= e(url('contact.php', ['topic' => 'careers'], 'enquiry')) ?>">Ask a question first</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/app/partials/footer.php'; ?>
