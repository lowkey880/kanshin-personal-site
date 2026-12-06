<?php
require __DIR__ . '/lib/bootstrap.php';
require ROOT . '/partials/components.php';
page_start('projects');
$list = items('projects');
$acts = items('activities');
include ROOT . '/partials/head.php';
?>
<section class="section page-title">
  <div class="wrap">
    <?= section_head('01', t('projects.kicker')) ?>
    <h1 data-reveal><?= e(t('projects.title')) ?></h1>
    <p class="lead" data-reveal><?= e(t('projects.lead')) ?></p>
  </div>
</section>

<section class="section" id="projects" aria-labelledby="projects-h">
  <div class="wrap">
    <?= section_head('02', t('projects.list_kicker')) ?>
    <h2 id="projects-h" data-reveal><?= e(t('projects.list_title')) ?></h2>
    <div class="project-list">
      <?php foreach ($list as $i => $p): $did = 'details-' . e($p['id']); ?>
      <article class="card project<?= todo_class($p) ?>" id="<?= e($p['id']) ?>" data-reveal style="--i:<?= $i ?>">
        <div class="project-head">
          <span class="num"><?= e($p['n']) ?></span>
          <h3><?= e(L($p['title'])) ?></h3>
          <p class="mono"><?= e(L($p['course'])) ?></p>
        </div>
        <p class="project-text"><?= e(L($p['text'])) ?></p>
        <?php if (!empty($p['tech'])): ?>
        <ul class="tags" aria-label="<?= e(t('projects.stack')) ?>"><?php foreach ($p['tech'] as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul>
        <?php endif; ?>
        <div class="btn-row project-actions">
          <?php if (!empty($p['link']) && !has_todo($p['link']) && str_starts_with($p['link'], 'https://github.com/')): ?>
          <a class="btn small" href="<?= e($p['link']) ?>" target="_blank" rel="noopener noreferrer"><?= github_icon() ?><?= e(t('projects.github')) ?><span class="sr-only"> (<?= e(t('ui.opens_new')) ?>)</span></a>
          <?php endif; ?>
          <button class="btn small ghost details-toggle" type="button" aria-expanded="true" aria-controls="<?= $did ?>"
                  data-show="<?= e(t('projects.details')) ?>" data-hide="<?= e(t('projects.details_hide')) ?>">
            <span class="txt"><?= e(t('projects.details_hide')) ?></span><svg class="chev" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
          </button>
        </div>
        <div class="details open" id="<?= $did ?>">
          <div class="details-inner">
            <?php if (!empty($p['features'])): ?>
            <ul class="feature-list"><?php foreach ($p['features'] as $f): ?><li><?= e(L($f)) ?></li><?php endforeach; ?></ul>
            <?php endif; ?>
            <?php
            if (($p['diagram'] ?? '') === 'architecture') { echo arch_diagram($p['diagram_steps'] ?? []); }
            elseif (($p['diagram'] ?? '') === 'pipeline') { echo '<figure class="diagram">' . pipeline_diagram() . '<figcaption><strong>' . e(t('projects.pipe_title')) . '.</strong> ' . e(t('projects.pipe_desc')) . '</figcaption></figure>'; }
            elseif (($p['diagram'] ?? '') === 'models') { echo models_diagram(); }
            ?>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section alt" id="how-ml" aria-labelledby="how-ml-h">
  <div class="wrap">
    <?= section_head('03', t('learn.kicker')) ?>
    <h2 id="how-ml-h" data-reveal><?= e(t('learn.title')) ?></h2>
    <p class="lead" data-reveal><?= e(t('learn.lead')) ?></p>
    <?= ml_steps() ?>
    <div class="card ml-try" data-scatter>
      <div class="ml-try-text">
        <h3><?= e(t('learn.try_title')) ?></h3>
        <p><?= e(t('learn.try_text')) ?></p>
        <div class="btn-row">
          <button class="btn small" type="button" data-act="train"><?= e(t('learn.train')) ?></button>
          <button class="btn small ghost" type="button" data-act="random"><?= e(t('learn.random')) ?></button>
          <button class="btn small ghost" type="button" data-act="reset"><?= e(t('learn.reset')) ?></button>
        </div>
        <p class="ml-status" role="status" aria-live="polite"
           data-classes="<?= e(t('learn.classes')) ?>" data-predicted="<?= e(t('learn.predicted')) ?>"
           data-need="<?= e(t('learn.need_train')) ?>" data-trained="<?= e(t('learn.trained')) ?>"></p>
        <p class="note"><?= e(t('learn.toy')) ?></p>
      </div>
      <div class="ml-try-plot"><?= ml_scatter() ?></div>
    </div>
  </div>
</section>

<section class="section" id="activities" aria-labelledby="activities-h">
  <div class="wrap">
    <?= section_head('04', t('activities.kicker')) ?>
    <h2 id="activities-h" data-reveal><?= e(t('activities.title')) ?></h2>
    <p class="lead" data-reveal><?= e(t('activities.lead')) ?></p>
    <div class="timeline acts">
      <span class="rail" aria-hidden="true"></span>
      <ol>
        <?php foreach ($acts as $a): $names = $a['_names'] ?? null; ?>
        <li data-reveal<?= todo_class($a) ? ' class="is-todo"' : '' ?>>
          <h3><?= e(L($a['title'])) ?></h3>
          <p><?= e(L($a['text'])) ?></p>
          <?php if (is_array($names) && !has_todo($names)): ?><p class="mono"><?= e(t('activities.names', ['names' => L($names)])) ?></p><?php endif; ?>
        </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </div>
</section>
<?php include ROOT . '/partials/footer.php'; ?>
