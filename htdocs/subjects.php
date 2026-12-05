<?php
require __DIR__ . '/lib/bootstrap.php';
require ROOT . '/partials/components.php';
page_start('subjects');
$list = items("subjects");
include ROOT . '/partials/head.php';
?>
<section class="section page-title">
  <div class="wrap">
    <?= section_head('01', t('subjects.kicker')) ?>
    <h1 data-reveal><?= e(t('subjects.title')) ?></h1>
    <p class="lead" data-reveal><?= e(t('subjects.lead')) ?></p>
  </div>
</section>
<section class="section">
  <div class="wrap">
    <ul class="list-rows">
      <?php foreach ($list as $i => $s): ?>
      <li data-reveal<?= todo_class($s) ? ' class="is-todo"' : '' ?>>
        <span class="mono">0<?= $i + 1 ?></span>
        <h3><?= e(L($s['name'])) ?></h3>
        <p><?= e(L($s['text'])) ?></p>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
<?php include ROOT . '/partials/footer.php'; ?>
