<?php
require_once __DIR__ . '/../includes/config.php';
require_login();
$page_title = 'Edit Kategori';
require_once __DIR__ . '/../includes/header.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM categories WHERE id = ? LIMIT 1'); $stmt->execute([$id]); $cat = $stmt->fetch();
if(!$cat){ echo '<div class="alert alert-danger">Kategori tidak ditemukan.</div>'; require_once __DIR__ . '/../includes/footer.php'; exit; }
?>
<div class="card">
  <div class="card-body">
    <form action="<?= BASE_URL ?>/admin/categories_update.php" method="post">
      <input type="hidden" name="id" value="<?= $cat['id'] ?>">
      <div class="mb-3">
        <label class="form-label">Nama Kategori</label>
        <input name="name" class="form-control" value="<?= htmlspecialchars($cat['name']) ?>" required>
      </div>
      <div class="d-grid"><button class="btn btn-primary">Simpan</button></div>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
