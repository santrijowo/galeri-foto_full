<?php
require_once __DIR__ . '/../includes/config.php';
require_login();
$page_title = 'Manajemen Foto';
require_once __DIR__ . '/../includes/header.php';

$photos = $pdo->query('SELECT p.*, c.name as category_name 
                       FROM photos p 
                       LEFT JOIN categories c ON p.category_id = c.id 
                       ORDER BY p.created_at DESC')->fetchAll();
$success = flash('success');
?>

<!-- Header Box -->
<div class="d-flex justify-content-between align-items-center mb-4 p-3 shadow-sm rounded bg-gradient" 
     style="background: linear-gradient(90deg, #d80c0cff, #cc0d0dff, #ff6a88, #ff99ac); color:white;">
  
<!-- Kiri -->
<h4 class="mb-0 fw-bold text-black">
  <i class="bi bi-images me-2"></i> Manajemen Foto
</h4>

  <!-- Kanan -->
  <div class="d-flex align-items-center gap-2">
    <a href="<?= BASE_URL ?>/admin/photos_add.php" 
       class="btn btn-glow btn-sm fw-bold shadow-sm rounded-pill px-4">
      <i class="bi bi-upload me-1"></i> Upload Foto
    </a>
    <span class="fw-bold">📂</span>
  </div>
</div>

<?php if($success): ?>
  <div class="alert alert-success shadow-sm"><?= $success ?></div>
<?php endif; ?>

<!-- Tabel Foto -->
<div class="card shadow-sm border-0 rounded">
  <div class="card-body p-0">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-danger text-center">
        <tr>
          <th style="width:120px">Preview</th>
          <th>Judul</th>
          <th>Kategori</th>
          <th>Dibuat</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($photos as $p): ?>
          <tr>
            <td class="text-center">
              <img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($p['filename']) ?>" 
                   alt="" class="img-thumbnail rounded shadow-sm" 
                   style="height:60px; object-fit:cover">
            </td>
            <td><?= htmlspecialchars($p['title']) ?></td>
            <td><?= htmlspecialchars($p['category_name']) ?></td>
            <td><span class="badge bg-dark text-white"><?= $p['created_at'] ?></span></td>
            <td class="text-center">
              <a href="<?= BASE_URL ?>/admin/photos_edit.php?id=<?= $p['id'] ?>" 
                 class="btn btn-sm btn-outline-primary rounded-pill px-3">
                <i class="bi bi-pencil-square"></i> Edit
              </a>
              <a href="<?= BASE_URL ?>/admin/photos_delete.php?id=<?= $p['id'] ?>" 
                 class="btn btn-sm btn-outline-danger rounded-pill px-3" 
                 onclick="return confirm('Hapus foto ini?')">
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
    background-color: #fff6f9;
    transition: 0.2s;
  }

  /* Tombol Upload Foto dengan efek glow */
  .btn-glow {
    background: linear-gradient(45deg, #ff9800, #ffc107, #ffeb3b);
    color: #000;
    border: none;
    font-weight: bold;
    transition: all 0.3s ease-in-out;
  }
  .btn-glow:hover {
    background: linear-gradient(45deg, #ffc107, #ffeb3b, #ff9800);
    box-shadow: 0 0 12px rgba(255,193,7,0.7);
    color: #000;
  }
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
