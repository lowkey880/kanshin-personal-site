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
  <div class="wrap grid">
    <div class="hero-text">
      <p class="mono" data-reveal>01 — <?= e(t('home.kicker')) ?></p>
      <h1 data-parallax aria-label="<?= e(t('site.name')) ?>">
        <span class="line" aria-hidden="true"><span style="--i:0"><?= e(t('site.first')) ?></span></span>
        <span class="line" aria-hidden="true"><span style="--i:1"><?= e(t('site.last')) ?></span></span>
      </h1>
      <p class="role-line" data-roles="<?= e($roles) ?>" aria-label="<?= e(explode('|', $roles)[0]) ?>"><span class="typed"><?= e(explode('|', $roles)[0]) ?></span><span class="caret" aria-hidden="true"></span></p>
      <p class="lead" data-reveal><?= e(t('home.intro')) ?></p>
      <div class="btn-row" data-reveal style="--i:1">
        <a class="btn" data-magnetic href="journey.php"><?= e(t('home.cta_journey')) ?> →</a>
        <a class="btn ghost" data-magnetic href="contact.php"><?= e(t('home.cta_contact')) ?></a>
      </div>
    </div>
    <div class="hero-photo" data-reveal>
      <div class="portrait landscape"><?= picture('san-francisco-golden-gate', '(max-width: 900px) 92vw, 600px', true) ?></div>
    </div>
  </div>
</section>

<div class="wrap"><?= ornament() ?></div>

<section class="section">
  <div class="wrap">
    <?= section_head('02', t('home.interests_kicker')) ?>
    <h2 data-reveal><?= e(t('home.interests_title')) ?></h2>
    <div class="cards">
      <?php foreach ($tiles as $i => [$id, $label]): ?>
      <a class="card tilt" data-reveal style="--i:<?= $i ?>" href="interests.php#<?= e($id) ?>">
        <span class="num">0<?= $i + 1 ?></span>
        <h3><?= e($label) ?></h3>
        <p class="mono"><?= e(t('home.interests_more')) ?> →</p>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<div class="marquee" aria-hidden="true">
  <div class="marquee-track">
    <?php for ($k = 0; $k < 2; $k++): foreach (['Machine Learning', 'Codeforces', 'Algorithms', 'Linear Algebra', 'OOP', 'Cycling', 'Big Almaty Peak', 'Web'] as $w): ?>
    <span><?= e($w) ?></span>
    <?php endforeach; endfor; ?>
  </div>
</div>

<section class="section" style="padding-top:clamp(48px,9vw,112px)">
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
      <a class="card tilt" data-reveal style="--i:<?= $i % 3 ?>" href="<?= e(url($id)) ?>"><h3><?= e(t('nav.' . $id)) ?></h3><p class="mono">→</p></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php include ROOT . '/partials/footer.php'; ?>
