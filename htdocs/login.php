<?php
require __DIR__ . '/lib/bootstrap.php';
require ROOT . '/lib/db.php';
require ROOT . '/lib/auth.php';
require ROOT . '/partials/components.php';
page_start('login');
session_boot();
if (is_logged_in()) {
    redirect('private.php');
}
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check()) {
        http_response_code(400);
        $error = t('contact.err_csrf');
    } else {
        $u = (string) ($_POST['username'] ?? '');
        $p = (string) ($_POST['password'] ?? '');
        if ($u === '' || $p === '' || strlen($u) > 64 || strlen($p) > 256) {
            $error = t('login.err_required');
        } else {
            try {
                if (attempt_login($u, $p)) {
                    redirect('private.php');
                }
                $error = t('login.error'); // same text for wrong password, unknown user, lockout
            } catch (Throwable $e) {
                error_log('[login] ' . $e->getMessage());
                $error = t('login.unavailable');
            }
        }
    }
}
include ROOT . '/partials/head.php';
?>
<section class="section page-title">
  <div class="wrap" style="max-width:520px">
    <?= section_head('01', t('login.kicker')) ?>
    <h1 data-reveal style="font-size:clamp(2rem,6vw,3.2rem)"><?= e(t('login.title')) ?></h1>
    <p class="lead"><?= e(t('login.lead')) ?></p>
    <?php if ($error): ?><p class="notice bad" role="alert"><?= e($error) ?></p><?php endif; ?>
    <form class="form" method="post" action="login.php" style="margin-top:24px">
      <?= csrf_field() ?>
      <div class="field"><label for="l-u"><?= e(t('login.username')) ?></label>
        <input id="l-u" name="username" type="text" required maxlength="64" autocomplete="username" autocapitalize="none" spellcheck="false"></div>
      <div class="field"><label for="l-p"><?= e(t('login.password')) ?></label>
        <input id="l-p" name="password" type="password" required maxlength="256" autocomplete="current-password"></div>
      <div><button class="btn" type="submit"><?= e(t('login.submit')) ?></button></div>
    </form>
  </div>
</section>
<?php include ROOT . '/partials/footer.php'; ?>
