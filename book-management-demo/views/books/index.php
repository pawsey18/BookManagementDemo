<?php declare(strict_types=1); ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
  <div>
    <h1 class="h3 mb-1">Books</h1>
    <p class="text-muted small mb-0">Catalog titles, linked authors/publishers, and current stock</p>
  </div>
  <a href="<?= htmlspecialchars(app_url('/books/create'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary">
    + Add Book
  </a>
</div>

<form method="get" action="<?= htmlspecialchars(app_url('/books'), ENT_QUOTES, 'UTF-8') ?>" class="row g-2 mb-3">
  <div class="col-sm-8 col-md-5">
    <input type="text" name="q" class="form-control" placeholder="Search by title or ISBN..."
           value="<?= htmlspecialchars((string) $search, ENT_QUOTES, 'UTF-8') ?>">
  </div>
  <div class="col-auto">
    <button type="submit" class="btn btn-outline-secondary">Search</button>
    <?php if ($search !== ''): ?>
      <a href="<?= htmlspecialchars(app_url('/books'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-link">Clear</a>
    <?php endif; ?>
  </div>
</form>

<div class="card shadow-sm border-0">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Title</th>
          <th>Author(s)</th>
          <th>Publisher(s)</th>
          <th>ISBN</th>
          <th>Year</th>
          <th class="text-end">Price</th>
          <th class="text-center">In Stock</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($books)): ?>
          <tr>
            <td colspan="8" class="text-center text-muted py-4">No books found.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($books as $book): ?>
            <?php $stock = (int) ($book['total_stock'] ?? 0); ?>
            <tr>
              <td class="fw-semibold"><?= htmlspecialchars((string) $book['title'], ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars((string) ($book['authors'] ?: '—'), ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars((string) ($book['publishers'] ?: '—'), ENT_QUOTES, 'UTF-8') ?></td>
              <td class="text-muted small"><?= htmlspecialchars((string) ($book['isbn'] ?: '—'), ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars((string) ($book['publish_year'] ?: '—'), ENT_QUOTES, 'UTF-8') ?></td>
              <td class="text-end">$<?= number_format((float) $book['price'], 2) ?></td>
              <td class="text-center">
                <span class="badge <?= $stock > 0 ? 'bg-success' : 'bg-secondary' ?>">
                  <?= $stock ?>
                </span>
              </td>
              <td class="text-end text-nowrap">
                <a href="<?= htmlspecialchars(app_url('/books/edit?id=' . (int) $book['book_id']), ENT_QUOTES, 'UTF-8') ?>"
                   class="btn btn-sm btn-outline-primary">Edit</a>
                <form method="post" action="<?= htmlspecialchars(app_url('/books/delete'), ENT_QUOTES, 'UTF-8') ?>"
                      class="d-inline" onsubmit="return confirm('Delete this book?');">
                  <input type="hidden" name="book_id" value="<?= (int) $book['book_id'] ?>">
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