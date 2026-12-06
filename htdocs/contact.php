<?php
require __DIR__ . '/lib/bootstrap.php';
require ROOT . '/partials/components.php';
page_start('contact');
session_boot(); // before any output: csrf_field() needs the session

/** Validate + store a message. Returns [ok(bool), errors(array)]. */
function handle_contact(): array
{
    if (!csrf_check()) {
        return [false, ['csrf' => 1]];
    }
    // Honeypot: bots fill it; pretend success but store nothing (AC-06)
    if (trim((string) ($_POST['website'] ?? '')) !== '') {
        return [true, []];
    }
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $msg = trim((string) ($_POST['message'] ?? ''));
    $err = [];
    $n = mb_strlen($name);
    if ($n < 2 || $n > 80) { $err['name'] = 1; }
    if (mb_strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) { $err['email'] = 1; }
    $m = mb_strlen($msg);
    if ($m < 10 || $m > 2000) { $err['message'] = 1; }
    if ($err) {
        return [false, $err];
    }
    $pdo = db();
    if (!$pdo) {
        return [false, ['unavailable' => 1]];
    }
    $ip = ip_hash();
    $q = $pdo->prepare('SELECT COUNT(*) FROM messages WHERE ip_hash = ? AND created_at > ?');
    $q->execute([$ip, time() - 600]);
    if ((int) $q->fetchColumn() >= 3) {
        return [false, ['rate' => 1]];
    }
    $pdo->prepare('INSERT INTO messages (name, email, message, ip_hash, created_at) VALUES (?,?,?,?,?)')
        ->execute([$name, $email, $msg, $ip, time()]);
    return [true, []];
}

$result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $result = handle_contact();
    } catch (Throwable $e) {
        error_log('[contact] ' . $e->getMessage());
        $result = [false, ['unavailable' => 1]];
    }
    if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result[0] ? ['ok' => true] : ['ok' => false, 'errors' => $result[1]]);
        exit;
    }
}
include ROOT . '/partials/head.php';
$errs = $result[1] ?? [];
$old = $result && !$result[0] ? $_POST : [];
?>
<section class="section page-title">
  <div class="wrap">
    <?= section_head('01', t('contact.kicker')) ?>
    <h1 data-reveal><?= e(t('contact.title')) ?></h1>
    <p class="lead" data-reveal><?= e(t('contact.lead')) ?></p>
  </div>
</section>
<section class="section">
  <div class="wrap grid">
    <div class="col-main">
      <h2 style="font-size:1.5rem"><?= e(t('contact.form_title')) ?></h2>
      <?php if ($result && $result[0]): ?><p class="notice ok" role="status"><?= e(t('contact.success')) ?></p><?php endif; ?>
      <?php foreach (['csrf', 'rate', 'unavailable'] as $k): if (isset($errs[$k])): ?><p class="notice bad" role="alert"><?= e(t('contact.err_' . $k)) ?></p><?php endif; endforeach; ?>
      <form class="form" method="post" action="contact.php" novalidate data-contact
            data-err-name="<?= e(t('contact.err_name')) ?>" data-err-email="<?= e(t('contact.err_email')) ?>" data-err-message="<?= e(t('contact.err_message')) ?>"
            data-err-csrf="<?= e(t('contact.err_csrf')) ?>" data-err-rate="<?= e(t('contact.err_rate')) ?>" data-err-unavailable="<?= e(t('contact.err_unavailable')) ?>"
            data-err-summary="<?= e(t('contact.err_summary')) ?>" data-success="<?= e(t('contact.success')) ?>" data-sending="<?= e(t('contact.sending')) ?>">
        <?= csrf_field() ?>
        <div class="hp" aria-hidden="true"><label>website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
        <?php foreach (['name' => 'text', 'email' => 'email'] as $f => $type): ?>
        <div class="field<?= isset($errs[$f]) ? ' invalid' : '' ?>" data-field="<?= $f ?>">
          <label for="f-<?= $f ?>"><?= e(t('contact.' . $f)) ?></label>
          <input id="f-<?= $f ?>" name="<?= $f ?>" type="<?= $type ?>" required maxlength="<?= $f === 'name' ? 80 : 254 ?>" autocomplete="<?= $f ?>" value="<?= e($old[$f] ?? '') ?>" aria-describedby="e-<?= $f ?>"<?= isset($errs[$f]) ? ' aria-invalid="true"' : '' ?>>
          <div class="err" id="e-<?= $f ?>"><?= isset($errs[$f]) ? e(t('contact.err_' . $f)) : '' ?></div>
        </div>
        <?php endforeach; ?>
        <div class="field<?= isset($errs['message']) ? ' invalid' : '' ?>" data-field="message">
          <label for="f-message"><?= e(t('contact.message')) ?></label>
          <textarea id="f-message" name="message" required maxlength="2000" aria-describedby="e-message"><?= e($old['message'] ?? '') ?></textarea>
          <div class="err" id="e-message"><?= isset($errs['message']) ? e(t('contact.err_message')) : '' ?></div>
        </div>
        <p class="mono"><?= e(t('contact.required_note')) ?></p>
        <p class="form-status" role="status" aria-live="polite" hidden></p>
        <div><button class="btn" type="submit" data-magnetic><?= e(t('contact.send')) ?></button></div>
      </form>
    </div>
    <aside class="col-side">
      <div class="card">
        <h2 style="font-size:1.1rem"><?= e(t('contact.email_title')) ?></h2>
        <div class="email-box"><?= email_markup() ?></div>
        <p class="btn-row" style="margin-top:14px">
          <button class="btn small ghost" type="button" data-copy-email><?= e(t('ui.copy_email')) ?></button>
          <a class="btn small ghost" href="contact.php" data-mailto>mailto</a>
        </p>
      </div>
      <?php $links = array_values(array_filter(content('social')['items'] ?? [], fn($l) => !has_todo($l['url']) && str_starts_with($l['url'], 'https://'))); ?>
      <?php if ($links): ?>
      <div class="card contact-links" style="margin-top:20px">
        <h2 style="font-size:1.1rem"><?= e(t('footer.social')) ?></h2>
        <ul class="social">
          <?php foreach ($links as $sl): ?>
          <li><a href="<?= e($sl['url']) ?>" target="_blank" rel="noopener noreferrer">
            <?= $sl['id'] === 'github' ? github_icon() : icon($sl['id'] === 'strava' ? 'p-run' : $sl['id']) ?>
            <span><?= e($sl['id'] === 'strava' ? t('interests.strava') : $sl['label']) ?></span><?php if ($sl['handle'] !== ''): ?> <span class="handle"><?= e($sl['handle']) ?></span><?php endif; ?>
            <span class="sr-only">(<?= e(t('ui.opens_new')) ?>)</span></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>
    </aside>
  </div>
</section>
<section class="section" id="privacy">
  <div class="wrap prose">
    <?= section_head('02', t('contact.privacy_title')) ?>
    <p><?= e(t('contact.privacy_text')) ?></p>
  </div>
</section>
<?php include ROOT . '/partials/footer.php'; ?>
