<?php declare(strict_types=1); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h1 class="h3 mb-1">Publishers</h1>
    <p class="text-muted small mb-0">Manage publishing houses linked to catalog books</p>
  </div>
  <a href="<?= htmlspecialchars(app_url('/publishers/create'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary">
    + Add Publisher
  </a>
</div>

<div class="card shadow-sm border-0">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Publisher Name</th>
          <th class="text-center">Linked Books</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($publishers)): ?>
          <tr>
            <td colspan="3" class="text-center text-muted py-4">No publishers yet.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($publishers as $pub): ?>
            <tr>
              <td class="fw-semibold"><?= htmlspecialchars((string) $pub['pub_name'], ENT_QUOTES, 'UTF-8') ?></td>
              <td class="text-center">
                <span class="badge bg-secondary"><?= (int) ($pub['book_count'] ?? 0) ?></span>
              </td>
              <td class="text-end text-nowrap">
                <a href="<?= htmlspecialchars(app_url('/publishers/edit?id=' . (int) $pub['pub_id']), ENT_QUOTES, 'UTF-8') ?>"
                   class="btn btn-sm btn-outline-primary">Edit</a>
                <form method="post" action="<?= htmlspecialchars(app_url('/publishers/delete'), ENT_QUOTES, 'UTF-8') ?>"
                      class="d-inline" onsubmit="return confirm('Delete this publisher?');">
                  <input type="hidden" name="pub_id" value="<?= (int) $pub['pub_id'] ?>">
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