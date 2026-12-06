<?php
require __DIR__ . '/lib/bootstrap.php';
require ROOT . '/partials/components.php';
page_start('interests');
$in = content('interests');
$movies = items('movies');
$skills = array_values(array_filter(content('skills')['items'] ?? [], 'publishable'));
$week = content('week')['items'] ?? [];
$run = content('running');
$peaks = items('peaks');
$goalPeak = array_values(array_filter($peaks, fn($p) => $p['status'] === 'goal'))[0] ?? null;
$tabs = ['sport', 'code', 'mountains', 'movies'];
include ROOT . '/partials/head.php';
?>
<section class="section page-title">
  <div class="wrap">
    <?= section_head('01', t('interests.kicker')) ?>
    <h1 data-reveal><?= e(t('interests.title')) ?></h1>
    <p class="lead" data-reveal><?= e(t('interests.lead')) ?></p>
  </div>
</section>
<section class="section">
  <div class="wrap" data-tabs>
    <div class="tabs" role="tablist" aria-label="<?= e(t('interests.tabs_label')) ?>">
      <span class="indicator" aria-hidden="true"></span>
      <?php foreach ($tabs as $i => $id): ?>
      <button role="tab" type="button" id="tab-<?= $id ?>" aria-controls="panel-<?= $id ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" tabindex="<?= $i === 0 ? 0 : -1 ?>"><?= e(t('interests.tab_' . $id)) ?></button>
      <?php endforeach; ?>
    </div>

    <div role="tabpanel" id="panel-sport" aria-labelledby="tab-sport" class="tab-panel">
      <div class="split">
        <ul class="list-rows">
          <?php foreach ($in['sport'] as $it): if (!publishable($it)) continue; ?>
          <li><h3><?= e(L($it['label'])) ?></h3><p><?= e(L($it['text'])) ?></p></li>
          <?php endforeach; ?>
        </ul>
        <div>
          <div class="counter" style="margin-bottom:32px"><div class="n" data-count="2">2</div><div class="l"><?= e(t('about.counter_cycling')) ?></div></div>
          <?php if (!empty($run['points'])): ?>
          <figure class="chart"><figcaption><?= e(t('interests.running_title')) ?></figcaption>
            <?= data_table(array_map(fn($p) => ['label' => $p['label'] ?? '', 'value' => $p['value'] ?? ''], $run['points']), ' km') ?></figure>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div role="tabpanel" id="panel-code" aria-labelledby="tab-code" class="tab-panel" hidden>
      <ul class="list-rows">
        <?php foreach ($in['code'] as $it): if (!publishable($it)) continue; ?>
        <li><h3><?= e(L($it['label'])) ?></h3><p><?= e(L($it['text'])) ?></p></li>
        <?php endforeach; ?>
      </ul>
      <div class="split" style="margin-top:48px">
        <figure class="chart" data-reveal>
          <figcaption style="margin:0 0 12px"><strong><?= e(t('interests.skills_title')) ?></strong> — <?= e(t('ui.self_assessment')) ?> (<?= e(t('ui.draft')) ?>)</figcaption>
          <?= radar_chart($skills) ?>
          <details class="chart-data"><summary><?= e(t('ui.chart_table')) ?></summary><?= skill_bars($skills) ?></details>
        </figure>
        <figure class="chart" data-reveal>
          <figcaption style="margin:0 0 12px"><strong><?= e(t('interests.week_title')) ?></strong> — <?= e(t('interests.week_desc')) ?> (<?= e(t('ui.draft')) ?>)</figcaption>
          <div style="max-width:300px"><?= donut_chart($week) ?></div>
        </figure>
      </div>
    </div>

    <div role="tabpanel" id="panel-mountains" aria-labelledby="tab-mountains" class="tab-panel" hidden>
      <div class="mtn-grid">
        <figure class="mtn-photo">
          <div class="portrait"><?= picture('big-almaty-peak-3680', '(max-width: 900px) 92vw, 440px') ?></div>
          <span class="glass-badge">3680 <?= e(t('ui.unit_m')) ?></span>
          <figcaption class="sr-only"><?= e(L(photo('big-almaty-peak-3680')['caption'] ?? '')) ?></figcaption>
        </figure>
        <div>
          <h2 class="h-sub"><?= e(t('interests.peaks_title')) ?></h2>
          <ul class="list-rows peaks-list">
            <?php foreach ($peaks as $p): if ($p['status'] !== 'climbed') continue; ?>
            <li<?= todo_class($p) ? ' class="is-todo"' : '' ?>>
              <div class="peak-row"><h3><?= e(L($p['name'])) ?></h3>
                <?php if (is_int($p['height'])): ?><span class="chip"><?= e(peak_height($p)) ?></span><?php endif; ?></div>
              <?php if (!empty($p['note'])): ?><p><?= e(L($p['note'])) ?></p><?php endif; ?>
            </li>
            <?php endforeach; ?>
          </ul>
          <?php if ($goalPeak): ?>
          <div class="card goal-card">
            <p class="label" style="margin-bottom:10px"><?= e(t('interests.goal_title')) ?></p>
            <h3><?= e(L($goalPeak['name'])) ?> — <?= e(peak_height($goalPeak)) ?></h3>
            <p><?= e(L($goalPeak['note'])) ?></p>
          </div>
          <?php endif; ?>
        </div>
      </div>
      <figure class="chart skyline" data-reveal>
        <figcaption class="chart-head"><strong><?= e(t('interests.skyline_title')) ?></strong> <span><?= e(t('interests.skyline_desc')) ?></span></figcaption>
        <?= skyline_chart($peaks) ?>
      </figure>
      <div class="split mtn-charts">
        <figure class="chart ladder" data-reveal>
          <figcaption class="chart-head"><strong><?= e(t('interests.ladder_title')) ?></strong> <span><?= e(t('interests.ladder_desc')) ?></span></figcaption>
          <?= altitude_ladder($peaks) ?>
        </figure>
        <figure class="chart progress-chart" data-reveal>
          <figcaption class="chart-head"><strong><?= e(t('interests.progress_title')) ?></strong> <span><?= e(t('interests.progress_desc')) ?></span></figcaption>
          <?= goal_progress($peaks) ?>
        </figure>
      </div>
    </div>
    <div role="tabpanel" id="panel-movies" aria-labelledby="tab-movies" class="tab-panel" hidden>
      <h2 style="font-size:1.4rem"><?= e(t('interests.movies_title')) ?></h2>
      <div class="cards">
        <?php foreach ($movies as $i => $m): ?>
        <article class="card"><span class="num">0<?= $i + 1 ?> · <?= (int) $m['year'] ?></span><h3><?= e($m['title']) ?></h3><p><?= e(L($m['text'])) ?></p></article>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
<?php include ROOT . '/partials/footer.php'; ?>
