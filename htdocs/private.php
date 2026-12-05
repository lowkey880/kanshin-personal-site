<?php
require __DIR__ . '/lib/bootstrap.php';
require ROOT . '/lib/db.php';
require ROOT . '/lib/auth.php';
require ROOT . '/partials/components.php';
page_start('private');
require_login();
header('Cache-Control: private, no-store');
$user = current_user();
$photos = array_values(array_filter(content('photos')['photos'] ?? [],
    fn($p) => ($p['visibility'] ?? '') === 'private' && !empty($p['widths']) && !has_todo($p['caption'] ?? '')));
$messages = [];
if (is_owner() && ($pdo = db())) {
    try {
        $messages = $pdo->query('SELECT name, email, message, created_at FROM messages ORDER BY id DESC LIMIT 100')->fetchAll();
    } catch (Throwable $e) {
        error_log('[private] ' . $e->getMessage());
    }
}
include ROOT . '/partials/head.php';
?>
<section class="section page-title">
  <div class="wrap">
    <?= section_head('01', t('private.kicker')) ?>
    <h1 data-reveal><?= e(t('private.title')) ?></h1>
    <p class="lead"><?= e(t('private.lead')) ?> <span class="mono"><?= e(t('private.signed_in', ['name' => $user['name']])) ?></span></p>
    <p><a class="btn small ghost" href="logout.php"><?= e(t('nav.logout')) ?></a></p>
  </div>
</section>
<section class="section">
  <div class="wrap">
    <?= section_head('02', t('private.gallery_title')) ?>
    <div class="polaroids">
      <?php foreach ($photos as $i => $p):
        $w = in_array(960, $p['widths'], true) ? 960 : max($p['widths']);
        $full = 'gallery.php?id=' . rawurlencode($p['id']) . '&w=' . max($p['widths']) . '&f=webp';
        $thumb = 'gallery.php?id=' . rawurlencode($p['id']) . '&w=480&f=webp'; ?>
      <figure class="polaroid unlock" style="animation-delay:<?= $i * 120 ?>ms">
        <button type="button" data-lightbox data-full="<?= e($full) ?>" data-alt="<?= e(L($p['alt'])) ?>" data-caption="<?= e(L($p['caption'])) ?>" aria-label="<?= e(t('ui.zoom')) ?>: <?= e(L($p['caption'])) ?>">
          <img src="<?= e($thumb) ?>" alt="<?= e(L($p['alt'])) ?>" width="480" height="<?= (int) round(480 * $p['height'] / $p['width']) ?>" loading="lazy" decoding="async">
        </button>
        <figcaption><?= e(L($p['caption'])) ?></figcaption>
      </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php if (is_owner()): ?>
<section class="section">
  <div class="wrap">
    <?= section_head('03', t('private.messages_title')) ?>
    <?php if (!$messages): ?><p><?= e(t('private.no_messages')) ?></p><?php endif; ?>
    <ul class="list-rows">
      <?php foreach ($messages as $m): ?>
      <li><h3><?= e($m['name']) ?> <span class="mono">&lt;<?= e($m['email']) ?>&gt;</span></h3>
        <p><?= nl2br(e($m['message'])) ?></p>
        <p class="mono"><?= e(t('private.received')) ?>: <?= e(date('Y-m-d H:i', (int) $m['created_at'])) ?> UTC</p></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
<?php endif; ?>
<div class="lightbox" role="dialog" aria-modal="true" aria-hidden="true" aria-label="<?= e(t('ui.zoom')) ?>">
  <button class="icon-btn x" type="button" aria-label="<?= e(t('ui.close')) ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 5l14 14M19 5L5 19"/></svg></button>
  <button class="icon-btn p" type="button" aria-label="<?= e(t('ui.prev')) ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg></button>
  <button class="icon-btn n" type="button" aria-label="<?= e(t('ui.next')) ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></button>
  <figure><img src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" alt=""><figcaption></figcaption></figure>
</div>
<?php include ROOT . '/partials/footer.php'; ?>
