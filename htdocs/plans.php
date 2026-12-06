<?php
require __DIR__ . '/lib/bootstrap.php';
require ROOT . '/partials/components.php';
page_start('plans');
$plan = content("plans")["text"] ?? null;
$talgar = array_values(array_filter(items("peaks"), fn($p) => $p["status"] === "goal"))[0] ?? null; $now = content("now")["text"] ?? null;
include ROOT . '/partials/head.php';
?>
<section class="section page-title">
  <div class="wrap">
    <?= section_head('01', t('plans.kicker')) ?>
    <h1 data-reveal><?= e(t('plans.title')) ?></h1>
    <?php if ($now): ?>
    <div class="card now-card" data-reveal style="margin-top:clamp(24px,4vw,40px)">
      <p class="mono"><span class="pulse" aria-hidden="true"></span><?= e(t('plans.now_title')) ?></p>
      <p class="now-text"><?= e(L($now)) ?></p>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php if ($plan): ?>
<section class="section">
  <div class="wrap">
    <?= section_head('02', t('plans.goal_kicker')) ?>
    <p class="quote" data-reveal><?= e(L($plan)) ?></p>
    <?php if ($talgar): ?>
    <a class="card goal-link" data-reveal href="interests.php#mountains">
      <span class="card-icon"><?= icon('p-mountain') ?></span>
      <span class="goal-body"><strong class="goal-title"><?= e(t('plans.talgar_title')) ?></strong>
        <span><?= e(t('plans.talgar_text')) ?></span>
        <span class="mono more"><?= e(t('plans.talgar_link')) ?> <span class="go" aria-hidden="true">→</span></span></span>
    </a>
    <?php endif; ?>
    <a class="card goal-link" data-reveal href="interests.php#sport">
      <span class="card-icon"><?= icon('p-run') ?></span>
      <span class="goal-body"><strong class="goal-title"><?= e(t('plans.marathon_title')) ?></strong>
        <span><?= e(t('plans.marathon_text')) ?></span>
        <span class="mono more"><?= e(t('plans.marathon_link')) ?> <span class="go" aria-hidden="true">→</span></span></span>
    </a>
  </div>
</section>
<?php endif; ?>
<?php include ROOT . '/partials/footer.php'; ?>
