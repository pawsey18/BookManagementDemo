<?php

declare(strict_types=1);

if (empty($breadcrumbs) || !is_array($breadcrumbs)) {
    return;
}
?>
<nav aria-label="breadcrumb" class="mb-3">
  <ol class="breadcrumb mb-0">
    <?php foreach ($breadcrumbs as $crumb): ?>
      <?php
      $label = htmlspecialchars((string) ($crumb['label'] ?? ''), ENT_QUOTES, 'UTF-8');
      $url = $crumb['url'] ?? null;
      ?>
      <?php if ($url !== null): ?>
        <li class="breadcrumb-item">
          <a href="<?= htmlspecialchars(app_url((string) $url), ENT_QUOTES, 'UTF-8') ?>"><?= $label ?></a>
        </li>
      <?php else: ?>
        <li class="breadcrumb-item active" aria-current="page"><?= $label ?></li>
      <?php endif; ?>
    <?php endforeach; ?>
  </ol>
</nav>