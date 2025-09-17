<?php
require_once __DIR__ . '/../includes/config.php';
require_login();

$id = (int)($_POST['id'] ?? 0);
$title = trim($_POST['title'] ?? '');
$desc = trim($_POST['description'] ?? '');
$category_id = (int)($_POST['category_id'] ?? 0);

if(!$id || !$title){
  flash('success', 'Input tidak valid'); header('Location: ' . BASE_URL . '/admin/photos.php'); exit;
}

// ambil current filename
$stmt = $pdo->prepare('SELECT filename FROM photos WHERE id = ? LIMIT 1'); $stmt->execute([$id]); $row = $stmt->fetch();
if(!$row){ flash('success','Foto tidak ditemukan'); header('Location: ' . BASE_URL . '/admin/photos.php'); exit; }
$filename = $row['filename'];

// jika ada file baru, proses upload
if(!empty($_FILES['photo']) && $_FILES['photo']['size'] > 0){
  $file = $_FILES['photo'];
  $allowed = ['image/jpeg','image/png','image/gif'];
  if(!in_array($file['type'], $allowed)){ flash('success','Tipe file tidak diizinkan'); header('Location: ' . BASE_URL . '/admin/photos.php'); exit; }
  if($file['size'] > 5 * 1024 * 1024){ flash('success','Ukuran file terlalu besar'); header('Location: ' . BASE_URL . '/admin/photos.php'); exit; }
  $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
  $newname = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
  $dest = __DIR__ . '/../uploads/' . $newname;
  if(!move_uploaded_file($file['tmp_name'], $dest)){ flash('success','Gagal menyimpan file'); header('Location: ' . BASE_URL . '/admin/photos.php'); exit; }
  // hapus file lama
  @unlink(__DIR__ . '/../uploads/' . $filename);
  $filename = $newname;
}

$pdo->prepare('UPDATE photos SET title=?, filename=?, description=?, category_id=? WHERE id=?')->execute([$title, $filename, $desc, $category_id, $id]);
flash('success','Foto berhasil diperbarui');
header('Location: ' . BASE_URL . '/admin/photos.php'); exit;
