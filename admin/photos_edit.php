<?php
require_once __DIR__ . '/../includes/config.php';
require_login();
$page_title = 'Edit Foto';
require_once __DIR__ . '/../includes/header.php';

$id = !empty($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare('SELECT * FROM photos WHERE id = ? LIMIT 1');
$stmt->execute([$id]);
$photo = $stmt->fetch();
if(!$photo){
  echo '<div class="alert alert-danger">Foto tidak ditemukan.</div>';
  require_once __DIR__ . '/../includes/footer.php';
  exit;
}
$categories = $pdo->query('SELECT id,name FROM categories ORDER BY name')->fetchAll();
?>
<div class="card">
  <div class="card-body">
    <form action="<?= BASE_URL ?>/admin/photos_update.php" method="post" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?= $photo['id'] ?>">
      <div class="mb-3">
        <label class="form-label">Judul</label>
        <input name="title" class="form-control" value="<?= htmlspecialchars($photo['title']) ?>" required>
      </div>.
      <div class="mb-3">
        <label class="form-label">Kategori</label>
        <select name="category_id" class="form-select" required>
          <?php foreach($categories as $c): ?>
            <option value="<?= $c['id'] ?>" <?= ($c['id']==$photo['category_id'])? 'selected':'' ?>><?= htmlspecialchars($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Ganti Foto (biarkan kosong jika tidak ingin mengganti)</label>
        <input type="file" name="photo" accept="image/*" class="form-control">
        <div class="mt-2"><img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($photo['filename']) ?>" alt="" class="img-thumbnail" style="height:100px; object-fit:cover"></div>
      </div>
      <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($photo['description']) ?></textarea>
      </div>
      <div class="d-grid"><button class="btn btn-primary">Simpan Perubahan</button></div>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
