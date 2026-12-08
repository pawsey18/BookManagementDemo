<?php declare(strict_types=1);

$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$isActive = static function (string $routePath) use ($currentPath): string {
    return str_contains($currentPath, $routePath) ? 'active fw-semibold' : '';
};
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= htmlspecialchars(app_url('/'), ENT_QUOTES, 'UTF-8') ?>">
      Book Management Demo
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
            aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link <?= $isActive('/books') ?>" href="<?= htmlspecialchars(app_url('/books'), ENT_QUOTES, 'UTF-8') ?>">Books</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $isActive('/authors') ?>" href="<?= htmlspecialchars(app_url('/authors'), ENT_QUOTES, 'UTF-8') ?>">Authors</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $isActive('/publishers') ?>" href="<?= htmlspecialchars(app_url('/publishers'), ENT_QUOTES, 'UTF-8') ?>">Publishers</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $isActive('/inventory') ?>" href="<?= htmlspecialchars(app_url('/inventory'), ENT_QUOTES, 'UTF-8') ?>">Inventory</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $isActive('/orders') ?>" href="<?= htmlspecialchars(app_url('/orders/shop'), ENT_QUOTES, 'UTF-8') ?>">Shop &amp; Orders</a>
        </li>
      </ul>

      <?php if (!empty($_SESSION['user_id'])): ?>
        <div class="d-flex align-items-center gap-3 text-light small">
          <span><?= htmlspecialchars((string) ($_SESSION['user_email'] ?? 'Signed in'), ENT_QUOTES, 'UTF-8') ?></span>
          <form method="post" action="<?= htmlspecialchars(app_url('/logout'), ENT_QUOTES, 'UTF-8') ?>" class="m-0">
            <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
          </form>
        </div>
      <?php endif; ?>
    </div>
  </div>
</nav>