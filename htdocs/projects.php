<?php
require __DIR__ . '/lib/bootstrap.php';
require ROOT . '/partials/components.php';
page_start('projects');
$list = items("projects");
include ROOT . '/partials/head.php';
?>
<section class="section page-title">
  <div class="wrap">
    <?= section_head('01', t('projects.kicker')) ?>
    <h1 data-reveal><?= e(t('projects.title')) ?></h1>
    <p class="lead" data-reveal><?= e(t('projects.lead')) ?></p>
  </div>
</section>
<section class="section">
  <div class="wrap cards" style="grid-template-columns:repeat(auto-fit,minmax(min(100%,340px),1fr))">
    <?php foreach ($list as $i => $p): ?>
    <article class="card tilt" data-reveal style="--i:<?= $i ?>">
      <?php if (!empty($p['image'])): ?><div class="figure-ph project-img"><?= picture($p['image'], '(max-width: 700px) 100vw, 400px') ?></div><?php endif; ?>
      <span class="num"><?= e($p['n']) ?></span>
      <h2 style="font-size:1.6rem"><?= e(L($p['title'])) ?></h2>
      <p class="mono"><?= e(t('projects.course')) ?>: <?= e(L($p['course'])) ?></p>
      <p><?= e(L($p['text'])) ?></p>
      <?php if (!empty($p['methods'])): ?>
      <ul class="tags" aria-label="<?= e(t('projects.stack')) ?>"><?php foreach ($p['methods'] as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul>
      <?php endif; ?>
      <?php if (!empty($p['link']) && !has_todo($p['link'])): ?>
      <p style="margin-top:16px"><a class="btn small ghost" href="<?= e($p['link']) ?>" rel="noopener"><?= e(t('projects.open')) ?> →</a></p>
      <?php endif; ?>
    </article>
    <?php endforeach; ?>
  </div>
</section>
<?php include ROOT . '/partials/footer.php'; ?>
