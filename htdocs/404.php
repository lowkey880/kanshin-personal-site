<?php
require __DIR__ . '/lib/bootstrap.php';
require ROOT . '/partials/components.php';
page_start('e404');
http_response_code(404);
include ROOT . '/partials/head.php';
?>
<section class="section page-title">
  <div class="wrap">
    <?= section_head('404', t('e404.kicker')) ?>
    <h1><?= e(t('e404.title')) ?></h1>
    <p class="lead"><?= e(t('e404.text')) ?></p>
    <p><a class="btn" href="./"><?= e(t('e404.back')) ?></a></p>
  </div>
</section>
<?php include ROOT . '/partials/footer.php'; ?>
