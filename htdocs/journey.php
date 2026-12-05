<?php
require __DIR__ . '/lib/bootstrap.php';
require ROOT . '/partials/components.php';
page_start('journey');
$tl = items("timeline");
include ROOT . '/partials/head.php';
?>
<section class="section page-title">
  <div class="wrap">
    <?= section_head('01', t('journey.kicker')) ?>
    <h1 data-reveal><?= e(t('journey.title')) ?></h1>
    <p class="lead" data-reveal><?= e(t('journey.lead')) ?></p>
  </div>
</section>
<section class="section">
  <div class="wrap">
    <ol class="timeline">
      <span class="rail" aria-hidden="true"></span>
      <?php foreach ($tl as $i => $it): ?>
      <li data-reveal<?= todo_class($it) ? ' class="is-todo"' : '' ?>>
        <span class="years"><?= e(L($it['years'])) ?></span>
        <h3><?= e(L($it['title'])) ?></h3>
        <p><?= e(L($it['text'])) ?></p>
      </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>
<?php include ROOT . '/partials/footer.php'; ?>
