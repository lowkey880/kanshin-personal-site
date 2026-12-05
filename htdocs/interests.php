<?php
require __DIR__ . '/lib/bootstrap.php';
require ROOT . '/partials/components.php';
page_start('interests');
$in = content('interests');
$movies = items('movies');
$skills = array_values(array_filter(content('skills')['items'] ?? [], 'publishable'));
$week = content('week')['items'] ?? [];
$run = content('running');
$cf = content('codeforces');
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
          <div class="counter" style="margin-bottom:32px"><div class="n" data-count="2">2</div><div class="l"><?= e(t('home.counter_cycling')) ?></div></div>
          <?php if (!empty($run['points'])): ?>
          <figure class="chart"><figcaption><?= e(t('interests.running_title')) ?></figcaption>
            <?= data_table(array_map(fn($p) => ['label' => $p['label'] ?? '', 'value' => $p['value'] ?? ''], $run['points']), ' km') ?></figure>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div role="tabpanel" id="panel-code" aria-labelledby="tab-code" class="tab-panel" hidden>
      <div class="split">
        <div>
          <ul class="list-rows">
            <?php foreach ($in['code'] as $it): if (!publishable($it)) continue; ?>
            <li><h3><?= e(L($it['label'])) ?></h3><p><?= e(L($it['text'])) ?></p></li>
            <?php endforeach; ?>
          </ul>
          <p style="margin-top:24px"><a class="btn" href="<?= e($cf['profile']) ?>" rel="noopener" target="_blank"><?= e(t('interests.cf_profile')) ?> ↗</a></p>
        </div>
        <figure class="chart cf-box" hidden data-cf="<?= e($cf['handle']) ?>" data-fallback="<?= e(json_encode($cf['points'] ?? [])) ?>" data-label="<?= e(t('interests.cf_chart_title')) ?>">
          <div class="cf-svg"></div>
          <figcaption><strong><?= e(t('interests.cf_chart_title')) ?></strong> — <?= e(t('interests.cf_chart_desc')) ?><br>
            <span class="mono"><span data-cf-n></span> <?= e(t('interests.cf_contests')) ?> · <?= e(t('interests.cf_last')) ?>: <span data-cf-last></span> · <?= e(t('interests.cf_max')) ?>: <span data-cf-max></span></span></figcaption>
        </figure>
      </div>
      <div class="split" style="margin-top:56px">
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
      <div class="split">
        <ul class="list-rows">
          <?php foreach ($in['mountains'] as $it): if (!publishable($it)) continue; ?>
          <li><h3><?= e(L($it['label'])) ?></h3><p><?= e(L($it['text'])) ?></p></li>
          <?php endforeach; ?>
        </ul>
        <figure class="chart"><?= peak_illustration() ?><figcaption><?= e(t('interests.peak_desc')) ?></figcaption></figure>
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
