<?php
require_once __DIR__ . '/../includes/config.php';
require_login();
$page_title = 'Upload Foto';
require_once __DIR__ . '/../includes/header.php';

$categories = $pdo->query('SELECT id,name FROM categories ORDER BY name')->fetchAll();
?>
<div class="card">
  <div class="card-body">
    <form action="<?= BASE_URL ?>/admin/photos_save.php" method="post" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label">Judul</label>
        <input name="title" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Kategori</label>
        <select name="category_id" class="form-select" required>
          <option value="">-- Pilih --</option>
          <?php foreach($categories as $c): ?>
            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Foto (jpg/png/gif, max 5MB)</label>
        <input type="file" name="photo" accept="image/*" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control" rows="4"></textarea>
      </div>
      <div class="d-grid"><button class="btn btn-success">Upload</button></div>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
