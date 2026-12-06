<?php
require __DIR__ . '/lib/bootstrap.php';
require ROOT . '/partials/components.php';
page_start('home');
$roles = t('home.roles');
$next = ['about', 'journey', 'subjects', 'interests', 'projects', 'activities', 'plans', 'contact'];
include ROOT . '/partials/head.php';
?>
<section class="hero">
  <div class="blobs" aria-hidden="true"><i></i><i></i><i></i></div>
  <div class="wrap grid">
    <div class="hero-text">
      <p class="label" data-reveal>01 — <?= e(t('home.kicker')) ?></p>
      <h1 aria-label="<?= e(t('site.name')) ?>">
        <span class="line" aria-hidden="true"><span style="--i:0"><?= e(t('site.first')) ?></span></span>
        <span class="line" aria-hidden="true"><span style="--i:1"><?= e(t('site.last')) ?></span></span>
      </h1>
      <p class="role-line" data-roles="<?= e($roles) ?>">
        <span class="sr-only"><?= e(str_replace('|', ', ', $roles)) ?></span>
        <span class="role-sizer" aria-hidden="true"><?php foreach (explode('|', $roles) as $r): ?><span><?= e($r) ?></span><?php endforeach; ?></span>
        <span class="role-live" aria-hidden="true"><span class="typed"><?= e(explode('|', $roles)[0]) ?></span><span class="caret"></span></span>
      </p>
      <p class="lead" data-reveal><?= e(t('home.intro')) ?></p>
      <div class="btn-row" data-reveal style="--i:1">
        <a class="btn" data-magnetic href="about.php"><?= e(t('home.cta_about')) ?> →</a>
        <a class="btn ghost" data-magnetic href="projects.php"><?= e(t('nav.projects')) ?></a>
      </div>
      <p class="chip now-chip" data-reveal style="--i:2"><span class="pulse" aria-hidden="true"></span><?= e(t('home.now_chip')) ?></p>
    </div>
    <div class="hero-photo" data-reveal style="--i:1">
      <div data-parallax="0.05">
        <div class="portrait landscape"><?= picture('san-francisco-golden-gate', '(max-width: 900px) 92vw, 600px', true) ?></div>
        <span class="glass-badge"><?= icon('pin') ?><?= e(t('home.photo_place')) ?></span>
      </div>
    </div>
  </div>
</section>

<section class="section alt next-section">
  <div class="wrap">
    <?= section_head('02', t('home.explore_kicker')) ?>
    <h2 data-reveal><?= e(t('home.explore_title')) ?></h2>
    <div class="cards next-cards">
      <?php foreach ($next as $i => $id): ?>
      <a class="card next-card" data-reveal style="--i:<?= $i % 4 ?>" href="<?= e(url($id)) ?>">
        <span class="card-icon"><?= icon('p-' . $id) ?></span>
        <h3><?= e(t('nav.' . $id)) ?></h3>
        <p><?= e(t('home.next_' . $id)) ?></p>
        <span class="go" aria-hidden="true">→</span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php include ROOT . '/partials/footer.php'; ?>
