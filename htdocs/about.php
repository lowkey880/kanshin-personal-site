<?php
require __DIR__ . '/lib/bootstrap.php';
require ROOT . '/partials/components.php';
page_start('about');
$tl = items('timeline');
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

<section class="section alt" id="journey" aria-labelledby="journey-h">
  <div class="wrap">
    <?= section_head('02', t('journey.kicker')) ?>
    <h2 id="journey-h" data-reveal><?= e(t('journey.title')) ?></h2>
    <div class="timeline journey">
      <span class="rail" aria-hidden="true"></span>
      <ol>
        <?php foreach ($tl as $it):
          $ph = !empty($it['photo']) ? photo($it['photo']) : null;
          $hasPhoto = $ph && ($ph['visibility'] ?? '') === 'public';
        ?>
        <?php $cls = trim(($hasPhoto ? 'has-photo' : '') . todo_class($it)); ?>
        <li data-reveal<?= $cls !== '' ? ' class="' . $cls . '"' : '' ?>>
          <div class="tl-text">
            <span class="years"><?= e(L($it['years'])) ?></span>
            <h3><?= e(L($it['title'])) ?></h3>
            <p><?= e(L($it['text'])) ?></p>
            <?php if (!empty($it['link'])): ?>
            <p><a class="more-link" href="<?= e(url($it['link'])) ?>"><?= e(t('journey.to_' . $it['link'])) ?> →</a></p>
            <?php endif; ?>
          </div>
          <?php if ($hasPhoto): $full = PUBLIC_IMG_URL . $ph['file'] . '-' . max($ph['widths']) . '.jpg'; ?>
          <figure class="tl-photo">
            <button type="button" class="tl-zoom" data-lightbox data-full="<?= e($full) ?>" data-alt="<?= e(L($ph['alt'])) ?>" data-caption="<?= e(L($ph['caption'])) ?>"
                    aria-label="<?= e(t('ui.zoom')) ?>: <?= e(L($ph['caption'])) ?>">
              <?= picture($it['photo'], '(max-width: 700px) 70vw, 280px') ?>
            </button>
            <figcaption><?= e(L($ph['caption'])) ?></figcaption>
          </figure>
          <?php endif; ?>
        </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </div>
</section>
<?php include ROOT . '/partials/lightbox.php'; ?>
<?php include ROOT . '/partials/footer.php'; ?>
