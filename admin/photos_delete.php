<?php
require_once __DIR__ . '/../includes/config.php';
require_login();
$id = (int)($_GET['id'] ?? 0);
if(!$id){ header('Location: ' . BASE_URL . '/admin/photos.php'); exit; }
$stmt = $pdo->prepare('SELECT filename FROM photos WHERE id=?'); $stmt->execute([$id]); $row = $stmt->fetch();
if($row){
  @unlink(__DIR__ . '/../uploads/' . $row['filename']);
  $pdo->prepare('DELETE FROM photos WHERE id=?')->execute([$id]);
}
flash('success','Foto dihapus');
header('Location: ' . BASE_URL . '/admin/photos.php'); exit;
