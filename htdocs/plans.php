<?php
require __DIR__ . '/lib/bootstrap.php';
require ROOT . '/partials/components.php';
page_start('plans');
$plan = content("plans")["text"] ?? null; $now = content("now")["text"] ?? null;
include ROOT . '/partials/head.php';
?>
<section class="section page-title">
  <div class="wrap">
    <?= section_head('01', t('plans.kicker')) ?>
    <h1 data-reveal><?= e(t('plans.title')) ?></h1>
    <?php if ($plan): ?><p class="quote" data-reveal><?= e(L($plan)) ?></p><?php endif; ?>
  </div>
</section>
<?php if ($now): ?>
<section class="section">
  <div class="wrap"><div class="card now-card" data-reveal>
    <p class="mono"><span class="pulse"></span><?= e(t('plans.now_title')) ?></p>
    <p style="font-size:1.25rem"><?= e(L($now)) ?></p>
  </div></div>
</section>
<?php endif; ?>
<?php include ROOT . '/partials/footer.php'; ?>
