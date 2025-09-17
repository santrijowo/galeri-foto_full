<?php
require_once __DIR__ . '/../includes/config.php';
require_login();
$page_title = 'Dashboard Admin';
require_once __DIR__ . '/../includes/header.php';

$count_photos = $pdo->query('SELECT COUNT(*) FROM photos')->fetchColumn();
$count_categories = $pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();
?>

<div class="row g-4">
  <!-- Card Jumlah Foto -->
  <div class="col-md-6 col-lg-3">
    <div class="card shadow-sm border-0 rounded-4 stat-card bg-gradient text-white"
         style="background: linear-gradient(135deg, #4e73df, #1cc88a);">
      <div class="card-body d-flex justify-content-between align-items-center">
       <div>
          <h6 class="fw-bold text-dark">Jumlah Foto</h6>
          <h3 class="fw-bolder text-dark"><?= $count_photos ?></h3>
        </div>
        <div class="icon-box bg-white text-success rounded-circle d-flex align-items-center justify-content-center">
          <i class="bi bi-images fs-3"></i>
        </div>
      </div>
    </div>
  </div>

  <!-- Card Jumlah Kategori -->
  <div class="col-md-6 col-lg-3">
    <div class="card shadow-sm border-0 rounded-4 stat-card bg-gradient text-white"
         style="background: linear-gradient(135deg, #f6c23e, #e74a3b);">
      <div class="card-body d-flex justify-content-between align-items-center">
      <div>
      <h6 class="fw-bold text-dark">Jumlah Kategori</h6>
       <h3 class="fw-bolder text-dark"><?= $count_categories ?></h3>
        </div>
        <div class="icon-box bg-white text-danger rounded-circle d-flex align-items-center justify-content-center">
          <i class="bi bi-folder2-open fs-3"></i>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Tombol Navigasi -->
<div class="mt-4 d-flex gap-3">
  <a href="<?= BASE_URL ?>/admin/photos.php" 
     class="btn btn-lg btn-primary shadow-sm rounded-pill px-4">
    <i class="bi bi-images me-2"></i> Manajemen Foto
  </a>
  <a href="<?= BASE_URL ?>/admin/categories.php" 
     class="btn btn-lg btn-warning shadow-sm rounded-pill px-4 text-dark">
    <i class="bi bi-folder2-open me-2"></i> Manajemen Kategori
  </a>
</div>

<style>
  /* Efek hover pada card */
  .stat-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }
  .stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
  }

  /* Kotak ikon */
  .icon-box {
    width: 60px;
    height: 60px;
    font-weight: bold;
  }
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
