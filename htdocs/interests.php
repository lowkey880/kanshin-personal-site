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
$half = $run['half'] ?? null;
$goalRun = $run['goal'] ?? null;
$totalKm = array_sum(array_map(fn($p) => (float) $p['km'], $run['points'] ?? []));
$strava = array_values(array_filter(content('social')['items'] ?? [], fn($l) => $l['id'] === 'strava' && !has_todo($l['url']) && str_starts_with($l['url'], 'https://www.strava.com/')))[0] ?? null;
$dec = LANG === 'en' ? '.' : ',';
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
      <button role="tab" type="button" id="tab-<?= $id ?>" aria-controls="panel-<?= $id ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" tabindex="<?= $i === 0 ? 0 : -1 ?>"><?= $id === 'sport' ? runner_svg('tab-runner') : '' ?><?= e(t('interests.tab_' . $id)) ?></button>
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
          <div class="counter"><div class="n" data-count="2">2</div><div class="l"><?= e(t('about.counter_cycling')) ?></div></div>
        </div>
      </div>

      <?php if (!empty($run['points'])): ?>
      <div class="run-block">
        <p class="label" data-reveal>02 — <?= e(t('interests.run_kicker')) ?></p>
        <h2 class="h-sub" data-reveal><?= e(t('interests.run_title')) ?></h2>
        <div class="counters run-counters">
          <div class="counter" data-reveal><div class="n">≈<span data-count="<?= (int) round($totalKm) ?>"><?= (int) round($totalKm) ?></span></div><div class="l"><?= e(t('interests.run_total_l')) ?></div></div>
          <?php if ($half): ?>
          <div class="counter" data-reveal style="--i:1"><div class="n"><span data-count="<?= e((string) $half['distance_km']) ?>" data-decimals="1" data-dec="<?= e($dec) ?>"><?= e(number_format($half['distance_km'], 1, $dec, '')) ?></span></div><div class="l"><?= e(t('interests.run_longest_l')) ?></div></div>
          <?php [$pm, $ps] = array_map('intval', explode(':', $half['pace'])); ?>
          <div class="counter" data-reveal style="--i:2"><div class="n"><span data-count="<?= $pm * 60 + $ps ?>" data-format="mss"><?= e($half['pace']) ?></span></div><div class="l"><?= e(t('interests.run_pace_l')) ?></div></div>
          <?php endif; ?>
        </div>

        <figure class="chart run-chart" data-reveal>
          <figcaption class="chart-head"><strong><?= e(t('interests.run_weeks_title')) ?></strong> <span><?= e(t('interests.run_weeks_desc')) ?></span></figcaption>
          <?= running_chart($run['points']) ?>
          <p class="chart-note"><?= e(t('interests.run_caption')) ?></p>
        </figure>

        <div class="race-grid">
          <?php if ($half): ?>
          <article class="card race" data-race>
            <p class="label" style="margin-bottom:8px"><?= e(t('interests.half_title')) ?></p>
            <p class="race-meta"><?= e(fmt_date($half['date'], true)) ?> · <?= e(L($half['place'])) ?> · <?= e(number_format($half['distance_km'], 2, $dec, '')) ?> <?= e(t('ui.unit_km')) ?></p>
            <div class="race-stats">
              <div><strong><?= e($half['moving_time']) ?></strong><span><?= e(t('interests.half_time')) ?></span></div>
              <div><strong><?= e($half['pace']) ?> <small><?= e(t('ui.per_km')) ?></small></strong><span><?= e(t('interests.half_pace')) ?></span></div>
            </div>
            <?= race_track() ?>
            <ul class="pr-badges" aria-label="<?= e(t('interests.prs')) ?>">
              <?php foreach ($half['prs'] as $k => $pr): ?><li style="--i:<?= $k ?>"><?= e(t('interests.pr_' . $pr)) ?></li><?php endforeach; ?>
            </ul>
          </article>
          <?php endif; ?>
          <?php if ($goalRun && $half): ?>
          <article class="card race-goal">
            <p class="label" style="margin-bottom:8px"><?= e(t('interests.goal_half_title')) ?></p>
            <?php if (!has_todo($goalRun['race'] ?? 'TODO_FILL')): ?><p class="race-meta"><?= e($goalRun['race']) ?><?= !has_todo($goalRun['date'] ?? 'TODO_FILL') ? ' · ' . e(fmt_date($goalRun['date'], true)) : '' ?></p><?php endif; ?>
            <p class="goal-time"><?= e(t('interests.goal_half_text', ['time' => $goalRun['target_time']])) ?></p>
            <?= race_track(true) ?>
          </article>
          <?php endif; ?>
        </div>

        <?php if ($strava): ?>
        <p class="strava-row"><a class="btn ghost" href="<?= e($strava['url']) ?>" target="_blank" rel="noopener noreferrer"><?= icon('p-run') ?><?= e(t('interests.strava')) ?><span class="sr-only"> (<?= e(t('ui.opens_new')) ?>)</span></a></p>
        <?php endif; ?>
      </div>
      <?php endif; ?>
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
