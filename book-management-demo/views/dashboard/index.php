<?php declare(strict_types=1); ?>


<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
  <div>
    <h1 class="h3 mb-1">Dashboard</h1>
    <p class="text-muted mb-0">Signed in as <?= htmlspecialchars((string) $userName, ENT_QUOTES, 'UTF-8') ?></p>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= htmlspecialchars(app_url('/books/create'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary btn-sm">+ Add Book</a>
    <a href="<?= htmlspecialchars(app_url('/orders/shop'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-success btn-sm">Order Stock</a>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-6 col-md-4 col-lg-2">
    <div class="card shadow-sm border-0 h-100">
      <div class="card-body">
        <div class="text-muted small">Books</div>
        <div class="h4 mb-0 fw-bold"><?= (int) ($counts['books'] ?? 0) ?></div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-4 col-lg-2">
    <div class="card shadow-sm border-0 h-100">
      <div class="card-body">
        <div class="text-muted small">Authors</div>
        <div class="h4 mb-0 fw-bold"><?= (int) ($counts['authors'] ?? 0) ?></div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-4 col-lg-2">
    <div class="card shadow-sm border-0 h-100">
      <div class="card-body">
        <div class="text-muted small">Publishers</div>
        <div class="h4 mb-0 fw-bold"><?= (int) ($counts['publishers'] ?? 0) ?></div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-4 col-lg-2">
    <div class="card shadow-sm border-0 h-100">
      <div class="card-body">
        <div class="text-muted small">Stock Units</div>
        <div class="h4 mb-0 fw-bold"><?= (int) ($counts['stock_units'] ?? 0) ?></div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-4 col-lg-2">
    <div class="card shadow-sm border-0 h-100">
      <div class="card-body">
        <div class="text-muted small">Orders</div>
        <div class="h4 mb-0 fw-bold"><?= (int) ($counts['orders'] ?? 0) ?></div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-4 col-lg-2">
    <div class="card shadow-sm border-0 h-100">
      <div class="card-body">
        <div class="text-muted small">Paid Total</div>
        <div class="h5 mb-0 fw-bold">$<?= number_format((float) ($counts['revenue'] ?? 0), 2) ?></div>
      </div>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-md-4">
    <div class="card h-100 shadow-sm border-0">
      <div class="card-body">
        <h2 class="h6 text-muted">Catalog</h2>
        <p class="mb-3">Manage books, authors, and publishers.</p>
        <a href="<?= htmlspecialchars(app_url('/books'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-sm btn-primary">Go to Books</a>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card h-100 shadow-sm border-0">
      <div class="card-body">
        <h2 class="h6 text-muted">Stock</h2>
        <p class="mb-3">Check available copies and adjust inventory.</p>
        <a href="<?= htmlspecialchars(app_url('/inventory'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-sm btn-outline-primary">View Inventory</a>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card h-100 shadow-sm border-0">
      <div class="card-body">
        <h2 class="h6 text-muted">Ordering</h2>
        <p class="mb-3">Order titles into stock with mock checkout.</p>
        <a href="<?= htmlspecialchars(app_url('/orders/shop'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-sm btn-outline-primary">Open Shop</a>
      </div>
    </div>
  </div>
</div>