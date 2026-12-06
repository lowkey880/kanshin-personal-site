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
$letterboxd = array_values(array_filter(content('social')['items'] ?? [], fn($l) => $l['id'] === 'letterboxd' && !has_todo($l['url']) && str_starts_with($l['url'], 'https://letterboxd.com/')))[0] ?? null;
$dec = LANG === 'en' ? '.' : ',';
$goalPeak = array_values(array_filter($peaks, fn($p) => $p['status'] === 'goal'))[0] ?? null;
$tabs = ['sport', 'code', 'mountains', 'movies', 'travel'];
$travel = content('travel');
$dests = array_values(array_filter($travel['items'] ?? [], fn($d) => publishable($d) && is_numeric($d['lat'] ?? null) && is_numeric($d['lon'] ?? null)));
$nCountries = count(array_unique(array_column($dests, 'cc')));
$nContinents = count(array_unique(array_column($dests, 'continent')));
$globeData = ['home' => ['lat' => $travel['home']['lat'], 'lon' => $travel['home']['lon'], 'name' => L($travel['home']['name'])],
    'items' => array_map(fn($d) => ['id' => $d['id'], 'lat' => (float) $d['lat'], 'lon' => (float) $d['lon'], 'name' => L($d['city'])], $dests)];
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
      <ol class="posters">
        <?php foreach ($movies as $i => $m): $ok = str_starts_with($m['letterboxd'] ?? '', 'https://letterboxd.com/film/'); ?>
        <li>
          <<?= $ok ? 'a href="' . e($m['letterboxd']) . '" target="_blank" rel="noopener noreferrer"' : 'div' ?> class="poster poster-<?= e($m['id']) ?>">
            <span class="poster-rank">0<?= $i + 1 ?></span>
            <span class="poster-year"><?= (int) $m['year'] ?></span>
            <strong class="poster-title"><?= e($m['title']) ?></strong>
            <span class="poster-reason"><?= e(L($m['text'])) ?></span>
            <?php if ($ok): ?><span class="poster-link">Letterboxd ↗<span class="sr-only"> — <?= e(t('interests.on_letterboxd', ['title' => $m['title']])) ?> (<?= e(t('ui.opens_new')) ?>)</span></span><?php endif; ?>
            <span class="strip" aria-hidden="true"></span>
          </<?= $ok ? 'a' : 'div' ?>>
        </li>
        <?php endforeach; ?>
      </ol>
      <?php if ($letterboxd): ?>
      <p class="strava-row letterboxd-row"><a class="btn ghost" href="<?= e($letterboxd['url']) ?>" target="_blank" rel="noopener noreferrer"><?= icon('film') ?><?= e(t('interests.letterboxd')) ?><span class="sr-only"> (<?= e(t('ui.opens_new')) ?>)</span></a></p>
      <?php endif; ?>
    </div>
    <div role="tabpanel" id="panel-travel" aria-labelledby="tab-travel" class="tab-panel" hidden>
      <div class="travel" data-travel>
        <p class="label"><?= e(t('travel.kicker')) ?></p>
        <h2><?= e(t('travel.title')) ?></h2>
        <p class="lead"><?= e(t('travel.lead')) ?></p>
        <ul class="chips travel-stats">
          <li><?= e(plural(count($dests), 'places')) ?></li>
          <li><?= e(plural($nCountries, 'countries')) ?></li>
          <li><?= e(plural($nContinents, 'continents')) ?></li>
        </ul>
        <ul class="dest-list" aria-label="<?= e(t('travel.list_label')) ?>">
          <?php foreach ($dests as $i => $d): ?>
          <li><button type="button" class="dest-btn" data-go="<?= $i ?>" aria-pressed="<?= $i ? 'false' : 'true' ?>" aria-controls="dest-cards"><span class="dot" aria-hidden="true"></span><?= e(L($d['city'])) ?><span class="sr-only">, <?= e(L($d['country'])) ?></span></button></li>
          <?php endforeach; ?>
        </ul>
        <p class="sr-only"><?= e(t('travel.keys_hint')) ?></p>
        <div class="travel-grid">
          <div class="globe-wrap" aria-hidden="true">
            <canvas class="globe" width="560" height="560" title="<?= e(t('travel.globe_alt')) ?>"></canvas>
            <span class="globe-home"><?= e(t('travel.home')) ?></span>
            <script type="application/json" class="globe-data"><?= json_encode($globeData, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
          </div>
          <div class="dest-side">
            <div class="dest-cards" id="dest-cards" aria-live="polite">
              <?php foreach ($dests as $i => $d):
                $phs = array_values(array_filter(array_map('photo', $d['photos']), fn($p) => $p && ($p['visibility'] ?? '') === 'public')); ?>
              <article class="card dest-card<?= $i ? '' : ' active' ?>" data-dest="<?= $i ?>"<?= $i ? ' hidden' : '' ?> aria-label="<?= e(L($d['city'])) ?>">
                <div class="dest-photos">
                  <?php foreach ($phs as $k => $ph): ?>
                  <figure class="dest-photo<?= $k ? '' : ' on' ?>"<?= $k ? ' hidden' : '' ?>>
                    <?= picture($ph['id'], '(max-width: 900px) 92vw, 460px') ?>
                    <figcaption><?= e(L($ph['caption'])) ?></figcaption>
                  </figure>
                  <?php endforeach; ?>
                </div>
                <?php if (count($phs) > 1): ?>
                <div class="photo-switch" role="group" aria-label="<?= e(t('travel.photos_of', ['city' => L($d['city'])])) ?>">
                  <?php foreach ($phs as $k => $ph): ?>
                  <button type="button" data-photo="<?= $k ?>" aria-pressed="<?= $k ? 'false' : 'true' ?>" aria-label="<?= e(L($ph['caption'])) ?>"><?= picture($ph['id'], '80px') ?></button>
                  <?php endforeach; ?>
                </div>
                <?php endif; ?>
                <div class="dest-body">
                  <p class="mono"><?= e(L($d['country'])) ?> · <?= e(t('travel.from')) ?></p>
                  <h3><?= e(L($d['city'])) ?></h3>
                  <p><?= e(L($d['text'])) ?></p>
                  <?php if (($d['link'] ?? '') === 'sport'): ?><p><a class="more-link" href="#sport" data-go-tab="sport"><?= e(t('travel.to_sport')) ?> →</a></p><?php endif; ?>
                </div>
              </article>
              <?php endforeach; ?>
            </div>
            <div class="dest-nav">
              <button class="icon-btn" type="button" data-step="-1" aria-label="<?= e(t('travel.prev')) ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg></button>
              <span class="dest-count mono" aria-hidden="true">1 / <?= count($dests) ?></span>
              <button class="icon-btn" type="button" data-step="1" aria-label="<?= e(t('travel.next')) ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php include ROOT . '/partials/footer.php'; ?>
