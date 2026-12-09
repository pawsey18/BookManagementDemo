<?php declare(strict_types=1);

$actionUrl = $isEdit ? app_url('/publishers/update') : app_url('/publishers/store');
?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h1 class="h3 mb-0"><?= $isEdit ? 'Edit Publisher' : 'Add Publisher' ?></h1>
  <a href="<?= htmlspecialchars(app_url('/publishers'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline-secondary btn-sm">
    &larr; Back to Publishers
  </a>
</div>

<div class="card shadow-sm border-0">
  <div class="card-body p-4">
    <form method="post" action="<?= htmlspecialchars($actionUrl, ENT_QUOTES, 'UTF-8') ?>">
      <?php if ($isEdit): ?>
        <input type="hidden" name="pub_id" value="<?= (int) $publisher['pub_id'] ?>">
      <?php endif; ?>

      <div class="mb-3">
        <label for="pub_name" class="form-label">Publisher Name <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="pub_name" name="pub_name" required maxlength="150"
               value="<?= htmlspecialchars((string) $publisher['pub_name'], ENT_QUOTES, 'UTF-8') ?>">
      </div>

      <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary">
          <?= $isEdit ? 'Save Changes' : 'Create Publisher' ?>
        </button>
        <a href="<?= htmlspecialchars(app_url('/publishers'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>