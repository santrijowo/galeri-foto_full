<?php
require_once __DIR__ . '/includes/config.php';
$page_title = 'Detail Foto';
require_once __DIR__ . '/includes/header.php';

$id = !empty($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare('SELECT p.*, c.name as category_name FROM photos p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ? LIMIT 1');
$stmt->execute([$id]);
$photo = $stmt->fetch();
if(!$photo){
  echo '<div class="alert alert-danger">Foto tidak ditemukan.</div>';
  require_once __DIR__ . '/includes/footer.php';
  exit;
}
?>
<div class="row">
  <div class="col-md-8">
    <img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($photo['filename']) ?>" class="img-fluid" alt="<?= htmlspecialchars($photo['title']) ?>">
  </div>
  <div class="col-md-4">
    <h3><?= htmlspecialchars($photo['title']) ?></h3>
    <p class="text-muted">Kategori: <?= htmlspecialchars($photo['category_name']) ?></p>
    <p><?= nl2br(htmlspecialchars($photo['description'])) ?></p>
    <a href="<?= BASE_URL ?>/" class="btn btn-outline-secondary mt-3">Kembali ke Galeri</a>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
