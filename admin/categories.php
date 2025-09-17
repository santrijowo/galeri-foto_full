<?php
require_once __DIR__ . '/../includes/config.php';
require_login();
$page_title = 'Manajemen Kategori';
require_once __DIR__ . '/../includes/header.php';

$cats = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();
$success = flash('success');
?>

<!-- Header Box -->
<div class="d-flex justify-content-between align-items-center mb-4 p-3 shadow-sm rounded bg-gradient" 
     style="background: linear-gradient(90deg, #2193b0, #6dd5ed); color: white;">
   <h4 class="mb-0 fw-bold text-dark">
      <i class="bi bi-folder-fill me-2"></i> Manajemen Kategori
      </h4>
  <a href="<?= BASE_URL ?>/admin/categories_add.php" 
   class="btn btn-glow fw-bold shadow-sm rounded-pill px-4">
   <i class="bi bi-plus-circle me-1"></i> Tambah Kategori
</a>

<style>
  .btn-glow {
    background: linear-gradient(45deg, #ff6a00, #ffcc00, #ff0080);
    color: #fff;
    border: none;
    transition: all 0.3s ease-in-out;
  }
  .btn-glow:hover {
    background: linear-gradient(45deg, #ffcc00, #ff0080, #ff6a00);
    box-shadow: 0 0 15px rgba(255, 128, 0, 0.8);
    color: #fff;
  }
</style>

</div>

<?php if($success): ?>
  <div class="alert alert-success shadow-sm"><?= $success ?></div>
<?php endif; ?>

<!-- Tabel Kategori -->
<div class="card shadow-sm border-0 rounded">
  <div class="card-body p-0">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-primary text-center">
        <tr>
          <th>Nama</th>
          <th style="width: 200px;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($cats as $c): ?>
          <tr>
            <td class="fw-semibold"><?= htmlspecialchars($c['name']) ?></td>
            <td class="text-center">
              <a href="<?= BASE_URL ?>/admin/categories_edit.php?id=<?= $c['id'] ?>" 
                 class="btn btn-sm btn-outline-primary rounded-pill px-3 me-2">
                <i class="bi bi-pencil-square"></i> Edit
              </a>
              <a href="<?= BASE_URL ?>/admin/categories_delete.php?id=<?= $c['id'] ?>" 
                 class="btn btn-sm btn-outline-danger rounded-pill px-3" 
                 onclick="return confirm('Hapus kategori ini?')">
                <i class="bi bi-trash"></i> Hapus
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<style>
  /* Hover baris tabel */
  table tbody tr:hover {
    background-color: #f1fbff;
    transition: 0.2s;
  }
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
