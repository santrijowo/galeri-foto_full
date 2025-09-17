<?php
require_once __DIR__ . '/includes/config.php';
$page_title = 'Galeri Publik';
require_once __DIR__ . '/includes/header.php';

// load categories
$cats = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();

// filter
$where = ' WHERE 1=1 ';
$params = [];
if (!empty($_GET['category'])) {
  $where .= ' AND p.category_id = ? '; // ✅ pakai alias p
  $params[] = (int)$_GET['category'];
}
if (!empty($_GET['q'])) {
  $where .= ' AND p.title LIKE ? ';
  $params[] = "%" . $_GET['q'] . "%";
}

$sql = 'SELECT p.*, c.name as category_name 
        FROM photos p 
        LEFT JOIN categories c ON p.category_id = c.id 
        ' . $where . ' 
        ORDER BY p.created_at DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$photos = $stmt->fetchAll();
?>

<!-- Hero Section -->
<div class="hero-section d-flex align-items-center justify-content-center text-center mb-5">
  <div class="overlay"></div>
  <div class="hero-box p-4 shadow-lg">
    <i class="bi bi-camera-fill display-3 text-white"></i>
    <h1 class="text-white fw-bold mt-2">Galeri Foto</h1>
    <p class="text-light mb-0">Temukan dan abadikan momen terbaik 📸</p>
  </div>
</div>

<div class="container my-4">
  <!-- Filter + Search -->
  <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <form method="get" class="d-flex flex-wrap w-100 gap-2">
      <!-- Kategori -->
      <select name="category" class="form-select shadow-sm" style="max-width:200px;" onchange="this.form.submit()">
        <option value="">🌐 Semua Kategori</option>
        <?php foreach ($cats as $c): ?>
          <option value="<?= $c['id'] ?>" <?= (!empty($_GET['category']) && $_GET['category'] == $c['id']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($c['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <!-- Search -->
      <div class="input-group shadow-sm" style="max-width:250px;">
        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
        <input type="text" name="q" class="form-control" placeholder="Cari foto..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
      </div>

      <!-- Tombol -->
      <button type="submit" class="btn btn-primary shadow-sm"><i class="bi bi-funnel"></i> Filter</button>
    </form>
  </div>

  <!-- Info jika kosong -->
  <?php if (!$photos): ?>
    <div class="alert alert-info text-center shadow-sm">
      Belum ada foto yang cocok dengan pencarian.
    </div>
  <?php endif; ?>

  <!-- Grid Foto -->
  <div class="row g-4">
    <?php foreach ($photos as $photo): ?>
      <div class="col-sm-6 col-md-4 col-lg-3">
        <div class="card h-100 shadow-sm border-0 hover-card">
          <div class="img-container">
            <a href="<?= BASE_URL ?>/photo.php?id=<?= $photo['id'] ?>">
              <img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($photo['filename']) ?>" 
                   class="card-img-top rounded" 
                   alt="<?= htmlspecialchars($photo['title']) ?>">
            </a>
          </div>
          <div class="card-body text-center">
            <h6 class="card-title fw-bold text-dark mb-1"><?= htmlspecialchars($photo['title']) ?></h6>
            <p class="small text-muted mb-0"><?= htmlspecialchars($photo['category_name']) ?></p>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<style>
  /* Hero Section */
  .hero-section {
    height: 350px;
    background: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .hero-section .overlay {
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.55);
  }
  .hero-box {
    position: relative;
    background: rgba(0,0,0,0.5);
    border-radius: 50px;
    max-width: 500px;
  }
  .hero-box:hover {
    transform: scale(1.03);
    transition: 0.3s ease-in-out;
  }

  /* Hover Card */
  .hover-card {
    transition: transform 0.25s ease, box-shadow 0.25s ease;
  }
  .hover-card:hover {
    transform: translateY(-6px);
    box-shadow: 0px 8px 20px rgba(0,0,0,0.15);
  }

  /* Gambar */
  .img-container {
    height: 200px;
    overflow: hidden;
  }
  .img-container img {
    height: 100%;
    width: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
  }
  .img-container:hover img {
    transform: scale(1.1);
  }
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
