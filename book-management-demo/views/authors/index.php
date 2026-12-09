<?php

declare(strict_types=1);
?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h1 class="h3 mb-1">Authors</h1>
    <p class="text-muted small mb-0">Manage author profiles linked to catalog books</p>
  </div>
  <a href="<?= htmlspecialchars(app_url('/authors/create'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary">
    + Add Author
  </a>
</div>

<div class="card shadow-sm border-0">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Name</th>
          <th class="text-center">Linked Books</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($authors)): ?>
          <tr>
            <td colspan="3" class="text-center text-muted py-4">No authors yet.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($authors as $author): ?>
            <?php $fullName = trim((string) $author['first_name'] . ' ' . (string) ($author['last_name'] ?? '')); ?>
            <tr>
              <td class="fw-semibold"><?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?></td>
              <td class="text-center">
                <span class="badge bg-secondary"><?= (int) ($author['book_count'] ?? 0) ?></span>
              </td>
              <td class="text-end text-nowrap">
                <a href="<?= htmlspecialchars(app_url('/authors/edit?id=' . (int) $author['author_id']), ENT_QUOTES, 'UTF-8') ?>"
                   class="btn btn-sm btn-outline-primary">Edit</a>
                <form method="post" action="<?= htmlspecialchars(app_url('/authors/delete'), ENT_QUOTES, 'UTF-8') ?>"
                      class="d-inline" onsubmit="return confirm('Delete this author?');">
                  <input type="hidden" name="author_id" value="<?= (int) $author['author_id'] ?>">
                  <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>