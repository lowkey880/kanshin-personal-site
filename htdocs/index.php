<?php
require __DIR__ . '/lib/bootstrap.php';
require ROOT . '/partials/components.php';
page_start('home');
$roles = t('home.roles');
$now = content('now')['text'] ?? null;
$subjects = items('subjects');
$tiles = [
  ['sport', t('interests.tab_sport')], ['code', t('interests.tab_code')],
  ['mountains', t('interests.tab_mountains')], ['movies', t('interests.tab_movies')],
];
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

<div class="marquee" aria-hidden="true">
  <div class="marquee-track">
    <?php for ($k = 0; $k < 2; $k++): foreach (explode('|', t('home.marquee')) as $w): ?>
    <span><?= e($w) ?></span>
    <?php endforeach; endfor; ?>
  </div>
</div>

<section class="section">
  <div class="wrap">
    <?= section_head('02', t('home.interests_kicker')) ?>
    <h2 data-reveal><?= e(t('home.interests_title')) ?></h2>
    <div class="cards">
      <?php foreach ($tiles as $i => [$id, $label]): ?>
      <a class="card tilt" data-reveal style="--i:<?= $i ?>" href="interests.php#<?= e($id) ?>">
        <span class="num">0<?= $i + 1 ?></span>
        <h3><?= e($label) ?></h3>
        <p class="mono more"><?= e(t('home.interests_more')) ?> →</p>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>


<section class="section alt">
  <div class="wrap">
    <?= section_head('03', t('home.now_kicker')) ?>
    <?php if ($now): ?>
    <div class="card now-card" data-reveal>
      <p class="mono"><span class="pulse"></span><?= e(t('home.now_title')) ?></p>
      <p class="quote"><?= e(L($now)) ?></p>
    </div>
    <?php endif; ?>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <?= section_head('04', t('home.numbers_kicker')) ?>
    <div class="counters">
      <?php foreach ([[2, 'counter_cycling'], [3680, 'counter_peak'], [3, 'counter_year'], [11, 'counter_school']] as $i => [$n, $k]): ?>
      <div class="counter" data-reveal style="--i:<?= $i ?>"><div class="n" data-count="<?= $n ?>"><?= $n ?></div><div class="l"><?= e(t('home.' . $k)) ?></div></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <?= section_head('05', t('home.explore_kicker')) ?>
    <div class="cards">
      <?php foreach (['about', 'journey', 'subjects', 'projects', 'activities', 'plans'] as $i => $id): ?>
      <a class="card tilt" data-reveal style="--i:<?= $i % 3 ?>" href="<?= e(url($id)) ?>"><h3><?= e(t('nav.' . $id)) ?></h3><p class="mono more">→</p></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php include ROOT . '/partials/footer.php'; ?>
