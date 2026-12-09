<?php declare(strict_types=1);

$actionUrl = $isEdit ? app_url('/authors/update') : app_url('/authors/store');
?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h1 class="h3 mb-0"><?= $isEdit ? 'Edit Author' : 'Add Author' ?></h1>
  <a href="<?= htmlspecialchars(app_url('/authors'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline-secondary btn-sm">
    &larr; Back to Authors
  </a>
</div>

<div class="card shadow-sm border-0">
  <div class="card-body p-4">
    <form method="post" action="<?= htmlspecialchars($actionUrl, ENT_QUOTES, 'UTF-8') ?>">
      <?php if ($isEdit): ?>
        <input type="hidden" name="author_id" value="<?= (int) $author['author_id'] ?>">
      <?php endif; ?>

      <div class="row g-3">
        <div class="col-md-6">
          <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
          <input type="text" class="form-control" id="first_name" name="first_name" required maxlength="100"
                 value="<?= htmlspecialchars((string) $author['first_name'], ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="col-md-6">
          <label for="last_name" class="form-label">Last Name</label>
          <input type="text" class="form-control" id="last_name" name="last_name" maxlength="100"
                 value="<?= htmlspecialchars((string) ($author['last_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
        </div>
      </div>

      <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary">
          <?= $isEdit ? 'Save Changes' : 'Create Author' ?>
        </button>
        <a href="<?= htmlspecialchars(app_url('/authors'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>