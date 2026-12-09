<?php declare(strict_types=1);

$actionUrl = $isEdit ? app_url('/books/update') : app_url('/books/store');
$selectedAuthors = $book['author_ids'] ?? [];
$selectedPublishers = $book['pub_ids'] ?? [];
?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h1 class="h3 mb-0"><?= $isEdit ? 'Edit Book' : 'Add Book' ?></h1>
  <a href="<?= htmlspecialchars(app_url('/books'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline-secondary btn-sm">
    &larr; Back to Books
  </a>
</div>

<div class="card shadow-sm border-0">
  <div class="card-body p-4">
    <form method="post" action="<?= htmlspecialchars($actionUrl, ENT_QUOTES, 'UTF-8') ?>">
      <?php if ($isEdit): ?>
        <input type="hidden" name="book_id" value="<?= (int) $book['book_id'] ?>">
      <?php endif; ?>

      <div class="row g-3">
        <div class="col-md-7">
          <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
          <input type="text" class="form-control" id="title" name="title" required maxlength="255"
                 value="<?= htmlspecialchars((string) $book['title'], ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="col-md-5">
          <label for="isbn" class="form-label">ISBN (10 or 13 digits)</label>
          <div class="input-group">
            <input type="text" class="form-control" id="isbn" name="isbn" maxlength="20"
                   placeholder="e.g. 9780140449136"
                   value="<?= htmlspecialchars((string) ($book['isbn'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
            <button type="button" id="btnLookupIsbn" class="btn btn-outline-primary">
              Lookup ISBN
            </button>
          </div>
          <div id="lookupStatus" class="form-text"></div>
        </div>

        <div class="col-md-4">
          <label for="publish_year" class="form-label">Publish Year</label>
          <input type="number" class="form-control" id="publish_year" name="publish_year" min="1000" max="2100"
                 value="<?= htmlspecialchars((string) ($book['publish_year'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="col-md-4">
          <label for="price" class="form-label">Price ($)</label>
          <input type="number" step="0.01" min="0" class="form-control" id="price" name="price" required
                 value="<?= htmlspecialchars((string) $book['price'], ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="col-md-6">
          <label for="author_ids" class="form-label">Author(s)</label>
          <select id="author_ids" name="author_ids[]" class="form-select" multiple size="5">
            <?php foreach ($authors as $author): ?>
              <?php
    $aid = (int) $author['author_id'];
    $fullName = trim($author['first_name'] . ' ' . ($author['last_name'] ?? ''));
    ?>
              <option value="<?= $aid ?>" <?= in_array($aid, $selectedAuthors, true) ? 'selected' : '' ?>>
                <?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?>
              </option>
            <?php endforeach; ?>
          </select>
          <div class="form-text">Hold Ctrl (or Cmd) to select multiple authors.</div>
        </div>

        <div class="col-md-6">
          <label for="pub_ids" class="form-label">Publisher(s)</label>
          <select id="pub_ids" name="pub_ids[]" class="form-select" multiple size="5">
            <?php foreach ($publishers as $pub): ?>
              <?php $pid = (int) $pub['pub_id']; ?>
              <option value="<?= $pid ?>" <?= in_array($pid, $selectedPublishers, true) ? 'selected' : '' ?>>
                <?= htmlspecialchars((string) $pub['pub_name'], ENT_QUOTES, 'UTF-8') ?>
              </option>
            <?php endforeach; ?>
          </select>
          <div class="form-text">Hold Ctrl (or Cmd) to select multiple publishers.</div>
        </div>

        <div class="col-12">
          <label for="description" class="form-label">Description</label>
          <textarea class="form-control" id="description" name="description" rows="3"><?= htmlspecialchars((string) ($book['description'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>
      </div>

      <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary">
          <?= $isEdit ? 'Save Changes' : 'Create Book' ?>
        </button>
        <a href="<?= htmlspecialchars(app_url('/books'), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>

<script>
document.getElementById('btnLookupIsbn')?.addEventListener('click', async () => {
  const isbnInput = document.getElementById('isbn');
  const titleInput = document.getElementById('title');
  const yearInput = document.getElementById('publish_year');
  const descInput = document.getElementById('description');
  const statusEl = document.getElementById('lookupStatus');

  const cleanIsbn = (isbnInput?.value || '').replace(/[^0-9Xx]/g, '');
  if (!cleanIsbn) {
    statusEl.textContent = 'Enter an ISBN first (e.g. 9780140449136).';
    statusEl.className = 'form-text text-danger';
    return;
  }

  statusEl.textContent = 'Fetching from Open Library...';
  statusEl.className = 'form-text text-muted';

  try {
    const editionRes = await fetch(`https://openlibrary.org/isbn/${encodeURIComponent(cleanIsbn)}.json`);
    if (!editionRes.ok) {
      statusEl.textContent = `Open Library returned ${editionRes.status} for ISBN ${cleanIsbn}.`;
      statusEl.className = 'form-text text-danger';
      return;
    }

    const edition = await editionRes.json();
    if (isbnInput) isbnInput.value = cleanIsbn.slice(0, 13);
    if (edition.title && titleInput) titleInput.value = edition.title;

    const yearMatch = String(edition.publish_date || '').match(/\b(1[0-9]{3}|20[0-9]{2})\b/);
    if (yearMatch && yearInput) {
      yearInput.value = yearMatch[1];
    }

    let descText = '';
    if (typeof edition.description === 'string') {
      descText = edition.description;
    } else if (edition.description && typeof edition.description.value === 'string') {
      descText = edition.description.value;
    }

    if (!descText && Array.isArray(edition.works) && edition.works[0]?.key) {
      const workRes = await fetch(`https://openlibrary.org${edition.works[0].key}.json`);
      if (workRes.ok) {
        const work = await workRes.json();
        if (typeof work.description === 'string') {
          descText = work.description;
        } else if (work.description && typeof work.description.value === 'string') {
          descText = work.description.value;
        }
      }
    }

    if (descText && descInput) {
      descInput.value = descText.trim();
    }

    const authorNames = [];
    if (Array.isArray(edition.authors)) {
      for (const a of edition.authors.slice(0, 3)) {
        if (a?.key) {
          const aRes = await fetch(`https://openlibrary.org${a.key}.json`);
          if (aRes.ok) {
            const aJson = await aRes.json();
            if (aJson?.name) authorNames.push(aJson.name);
          }
        }
      }
    }

    const pubNames = Array.isArray(edition.publishers) ? edition.publishers.slice(0, 2) : [];
    const extras = [];
    if (authorNames.length) extras.push('Authors: ' + authorNames.join(', '));
    if (pubNames.length) extras.push('Publishers: ' + pubNames.join(', '));

    statusEl.textContent = 'Loaded from Open Library.' + (extras.length ? ' (' + extras.join(' | ') + ')' : '');
    statusEl.className = 'form-text text-success';
  } catch (err) {
    statusEl.textContent = 'Network/JS error: ' + (err?.message || err);
    statusEl.className = 'form-text text-danger';
  }
});
</script>