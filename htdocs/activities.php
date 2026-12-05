<?php
require __DIR__ . '/lib/bootstrap.php';
require ROOT . '/partials/components.php';
page_start('activities');
$list = items("activities");
include ROOT . '/partials/head.php';
?>
<section class="section page-title">
  <div class="wrap">
    <?= section_head('01', t('activities.kicker')) ?>
    <h1 data-reveal><?= e(t('activities.title')) ?></h1>
    <p class="lead" data-reveal><?= e(t('activities.lead')) ?></p>
  </div>
</section>
<section class="section">
  <div class="wrap">
    <ul class="list-rows">
      <?php foreach ($list as $i => $a): ?>
      <li data-reveal<?= todo_class($a) ? ' class="is-todo"' : '' ?>>
        <span class="mono">0<?= $i + 1 ?></span>
        <h3><?= e(L($a['title'])) ?></h3>
        <p><?= e(L($a['text'])) ?></p>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
<?php include ROOT . '/partials/footer.php'; ?>
