</main>
<footer class="site-footer">
  <?= ornament() ?>
  <div class="wrap">
    <div class="footer-row">
    <p style="margin:0">© 2026 <?= e(t('site.name')) ?> · <?= e(t('footer.made')) ?></p>
    <nav aria-label="<?= e(t('footer.privacy')) ?>">
      <a href="contact.php#privacy"><?= e(t('footer.privacy')) ?></a>
      <a href="contact.php"><?= e(t('nav.contact')) ?></a>
      <?php if (is_logged_in()): ?>
        <a href="private.php"><?= e(t('nav.private')) ?></a>
        <a href="logout.php"><?= e(t('nav.logout')) ?></a>
      <?php else: ?>
        <a href="login.php"><?= e(t('nav.login')) ?></a>
      <?php endif; ?>
      <a href="#main"><?= e(t('footer.top')) ?></a>
    </nav>
    </div>
    <div class="footer-row">
      <ul class="social" aria-label="<?= e(t('footer.social')) ?>">
        <?php foreach (content('social')['items'] ?? [] as $sl): if (empty($sl['footer']) || has_todo($sl['url'])) { continue; } ?>
        <li><a href="<?= e($sl['url']) ?>" target="_blank" rel="noopener noreferrer">
          <?= $sl['id'] === 'github' ? github_icon() : icon($sl['id']) ?>
          <span><?= e($sl['label']) ?></span> <span class="handle"><?= e($sl['handle']) ?></span>
          <span class="sr-only">(<?= e(t('footer.opens_new')) ?>)</span></a></li>
        <?php endforeach; ?>
      </ul>
      <p class="care" style="margin:0"><?= e(t('footer.care')) ?></p>
    </div>
  </div>
</footer>
<div class="toast" role="status" aria-live="polite"></div>
<div class="palette" role="dialog" aria-modal="true" aria-label="<?= e(t('ui.palette_title')) ?>" hidden>
  <div class="palette-box">
    <input type="text" role="combobox" aria-expanded="true" aria-controls="palette-list" aria-autocomplete="list"
           placeholder="<?= e(t('ui.palette_placeholder')) ?>" aria-label="<?= e(t('ui.palette_title')) ?>" autocomplete="off">
    <ul id="palette-list" role="listbox"></ul>
    <div class="hint"><?= e(t('ui.palette_hint')) ?></div>
  </div>
</div>
<script type="application/json" id="app-config"><?= json_encode([
    'lang' => LANG,
    'palette' => [
        'pages' => array_map(fn($id) => ['id' => $id, 'label' => t('nav.' . $id), 'href' => url($id)],
            ['home', 'about', 'journey', 'subjects', 'interests', 'projects', 'activities', 'plans', 'contact']),
        'langs' => array_map(fn($l) => ['id' => $l, 'label' => LANG_LABELS[$l], 'href' => lang_url($l)], array_values(array_diff(LANGS, [LANG]))),
        'strings' => ['theme' => t('ui.palette_theme'), 'lang' => t('ui.palette_lang'), 'empty' => t('ui.palette_empty')],
    ],
    'ui' => ['copied' => t('ui.copied'), 'copyFailed' => t('ui.copy_failed'), 'easter' => t('ui.easter'),
             'menuOpen' => t('ui.menu_open'), 'menuClose' => t('ui.menu_close')],
], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<script type="module" src="assets/js/main.js"></script>
</body>
</html>
