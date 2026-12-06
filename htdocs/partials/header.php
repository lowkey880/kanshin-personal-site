<?php
$page = $GLOBALS['PAGE'];
$nav = ['home', 'about', 'journey', 'subjects', 'interests', 'projects', 'activities', 'plans', 'contact'];
$logged = is_logged_in();
?>
<header class="site-header">
  <div class="wrap">
    <a class="brand" href="./" <?= $page === 'home' ? 'aria-current="page"' : '' ?>>
      <span class="brand-mark" aria-hidden="true"><?= e(t('site.short')) ?></span>
      <span class="brand-text"><?= e(t('site.name')) ?></span>
    </a>

    <nav class="main-nav" id="main-nav" aria-label="<?= e(t('nav.label')) ?>">
      <ul>
        <?php $ni = 0; foreach ($nav as $id): if ($id === 'home') { continue; } ?>
        <li style="--i:<?= $ni++ ?>"><a href="<?= e(url($id)) ?>"<?= $page === $id ? ' aria-current="page"' : '' ?>><?= e(t('nav.' . $id)) ?></a></li>
        <?php endforeach; ?>
        <?php if ($logged): ?>
        <li style="--i:<?= $ni++ ?>"><a href="private.php"<?= $page === 'private' ? ' aria-current="page"' : '' ?>><?= e(t('nav.private')) ?></a></li>
        <?php endif; ?>
        <li class="nav-auth" style="--i:<?= $ni ?>"><a href="<?= $logged ? 'logout.php' : 'login.php' ?>"><?= e(t($logged ? 'nav.logout' : 'nav.login')) ?></a></li>
        <span class="nav-line" aria-hidden="true"></span>
      </ul>
    </nav>

    <div class="header-tools">
      <nav class="lang-switch" aria-label="<?= e(t('ui.lang_label')) ?>">
        <span class="pill" aria-hidden="true"></span>
        <?php foreach (LANGS as $l): ?>
        <a href="<?= e(lang_url($l)) ?>" lang="<?= e($l) ?>" hreflang="<?= e($l) ?>"<?= $l === LANG ? ' aria-current="true"' : '' ?>><?= e(LANG_LABELS[$l]) ?></a>
        <?php endforeach; ?>
      </nav>
      <button class="icon-btn theme-btn" type="button" aria-label="<?= e(t('ui.theme_toggle')) ?>">
        <svg class="sun" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
        <svg class="moon" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
      </button>
      <button class="icon-btn palette-btn" type="button" aria-label="<?= e(t('ui.palette_open')) ?>" aria-haspopup="dialog">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
      </button>
      <a class="icon-btn auth-btn<?= $logged ? ' on' : '' ?>" href="<?= $logged ? 'logout.php' : 'login.php' ?>" aria-label="<?= e(t($logged ? 'nav.logout' : 'nav.login')) ?>" title="<?= e(t($logged ? 'nav.logout' : 'nav.login')) ?>">
        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="11" width="14" height="10" rx="2.5"/><path d="<?= $logged ? 'M8 11V7a4 4 0 0 1 7.6-1.8' : 'M8 11V7a4 4 0 0 1 8 0v4' ?>"/></svg>
      </a>
      <button class="icon-btn menu-btn" type="button" aria-expanded="false" aria-controls="main-nav"
              aria-label="<?= e(t('ui.menu_open')) ?>" data-open="<?= e(t('ui.menu_open')) ?>" data-close="<?= e(t('ui.menu_close')) ?>">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path class="m-open" d="M4 7h16M4 12h16M4 17h16"/></svg>
      </button>
    </div>
  </div>
</header>
