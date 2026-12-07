<?php declare(strict_types=1); ?>
<div class="card shadow-sm border-0">
  <div class="card-body p-4">
    <h1 class="h4 mb-1">Book Management Demo</h1>
    <p class="text-muted small mb-4">Sign in with your seeded account</p>

    <form method="post" action="<?= htmlspecialchars(app_url('/login'), ENT_QUOTES, 'UTF-8') ?>">
      <div class="mb-3">
        <label for="email" class="form-label">Email address</label>
        <input type="email" class="form-control" id="email" name="email" required autofocus>
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password" required>
      </div>

      <button type="submit" class="btn btn-primary w-100">Sign In</button>
    </form>
  </div>
</div>