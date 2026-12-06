<?php /* Shared photo lightbox (assets/js/lightbox.js). Include once per page, after the [data-lightbox] buttons. */ ?>
<div class="lightbox" role="dialog" aria-modal="true" aria-hidden="true" aria-label="<?= e(t('ui.zoom')) ?>">
  <button class="icon-btn x" type="button" aria-label="<?= e(t('ui.close')) ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 5l14 14M19 5L5 19"/></svg></button>
  <button class="icon-btn p" type="button" aria-label="<?= e(t('ui.prev')) ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg></button>
  <button class="icon-btn n" type="button" aria-label="<?= e(t('ui.next')) ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></button>
  <figure><img src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" alt=""><figcaption></figcaption></figure>
</div>
