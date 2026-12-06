<?php
require __DIR__ . '/lib/bootstrap.php';
require ROOT . '/partials/components.php';
page_start('about');

include ROOT . '/partials/head.php';
?>
<section class="section page-title">
  <div class="wrap grid">
    <div class="col-main prose">
      <?= section_head('01', t('about.kicker')) ?>
      <h1 data-reveal><?= e(t('about.title')) ?></h1>
      <p data-reveal><?= e(t('about.p1')) ?></p>
      <p data-reveal><?= e(t('about.p2')) ?></p>
      <p data-reveal><?= e(t('about.p3')) ?></p>
    </div>
    <aside class="col-side" data-reveal>
      <div class="portrait" style="margin-bottom:24px"><?= picture('portrait-main', '(max-width: 900px) 340px, 380px') ?></div>
      <div class="card">
        <h2 style="font-size:1.1rem"><?= e(t('about.facts_title')) ?></h2>
        <dl class="facts">
          <?php foreach (['city', 'uni', 'programme', 'school', 'focus'] as $k): ?>
          <dt><?= e(t('about.fact_' . $k)) ?></dt><dd><?= e(t('about.fact_' . $k . '_v')) ?></dd>
          <?php endforeach; ?>
        </dl>
      </div>
      <div class="about-numbers">
        <h2 class="label" data-reveal><?= e(t('about.numbers_title')) ?></h2>
        <div class="counters">
          <?php foreach ([[2, 'counter_cycling'], [3680, 'counter_peak'], [3, 'counter_year'], [11, 'counter_school']] as $i => [$n, $k]): ?>
          <div class="counter" data-reveal style="--i:<?= $i ?>"><div class="n" data-count="<?= $n ?>"><?= $n ?></div><div class="l"><?= e(t('about.' . $k)) ?></div></div>
          <?php endforeach; ?>
        </div>
      </div>
    </aside>
  </div>
</section>
<?php include ROOT . '/partials/footer.php'; ?>
