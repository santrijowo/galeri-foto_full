<?php
require_once __DIR__ . '/../includes/config.php';
require_login();

if(empty($_FILES['photo']) || empty($_POST['title']) || empty($_POST['category_id'])){
  flash('success', 'Input tidak lengkap'); header('Location: ' . BASE_URL . '/admin/photos.php'); exit;
}

$title = trim($_POST['title']);
$desc = trim($_POST['description'] ?? '');
$category_id = (int)$_POST['category_id'];

$file = $_FILES['photo'];
$allowed = ['image/jpeg','image/png','image/gif'];
if(!in_array($file['type'], $allowed)){
  flash('success', 'Tipe file tidak diizinkan'); header('Location: ' . BASE_URL . '/admin/photos.php'); exit;
}
if($file['size'] > 5 * 1024 * 1024){
  flash('success', 'Ukuran file terlalu besar'); header('Location: ' . BASE_URL . '/admin/photos.php'); exit;
}

$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
$newname = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
$dest = __DIR__ . '/../uploads/' . $newname;

if(!move_uploaded_file($file['tmp_name'], $dest)){
  flash('success', 'Gagal menyimpan file'); header('Location: ' . BASE_URL . '/admin/photos.php'); exit;
}

$stmt = $pdo->prepare('INSERT INTO photos (title, filename, description, category_id, created_at) VALUES (?,?,?,?,NOW())');
$stmt->execute([$title, $newname, $desc, $category_id]);
flash('success', 'Foto berhasil diupload');
header('Location: ' . BASE_URL . '/admin/photos.php'); exit;
