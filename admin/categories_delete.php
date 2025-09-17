<?php
require_once __DIR__ . '/../includes/config.php';
require_login();
$id = (int)($_GET['id'] ?? 0);
if($id){
  // set photos category_id to NULL first (ON DELETE SET NULL in schema), then delete
  $pdo->prepare('UPDATE photos SET category_id = NULL WHERE category_id = ?')->execute([$id]);
  $pdo->prepare('DELETE FROM categories WHERE id = ?')->execute([$id]);
  flash('success','Kategori dihapus');
}
header('Location: ' . BASE_URL . '/admin/categories.php'); exit;
