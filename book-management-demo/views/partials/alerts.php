<?php

declare(strict_types=1);

if (empty($flash) || !is_array($flash)) {
    return;
}

$allowedTypes = ['success', 'danger', 'warning', 'info'];
$type = in_array($flash['type'] ?? '', $allowedTypes, true) ? $flash['type'] : 'info';
$message = htmlspecialchars((string) ($flash['message'] ?? ''), ENT_QUOTES, 'UTF-8');
?>
<div class="alert alert-<?= $type ?> alert-dismissible fade show" role="alert">
  <?= $message ?>
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>