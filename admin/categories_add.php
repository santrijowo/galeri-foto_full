<?php
require_once __DIR__ . '/../includes/config.php';
require_login();
$page_title = 'Tambah Kategori';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <div class="card-body">
    <form action="<?= BASE_URL ?>/admin/categories_save.php" method="post">
      <div class="mb-3">
        <label class="form-label">Nama Kategori</label>
        <input name="name" class="form-control" required>
      </div>
      <div class="d-grid"><button class="btn btn-primary">Simpan</button></div>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
