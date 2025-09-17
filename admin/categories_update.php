<?php
require_once __DIR__ . '/../includes/config.php';
require_login();
$id = (int)($_POST['id'] ?? 0);
$name = trim($_POST['name'] ?? '');
if(!$id || !$name){ flash('success','Input tidak valid'); header('Location: ' . BASE_URL . '/admin/categories.php'); exit; }
$slug = strtolower(preg_replace('/[^a-z0-9]+/','-', $name));
$pdo->prepare('UPDATE categories SET name=?, slug=? WHERE id=?')->execute([$name, $slug, $id]);
flash('success','Kategori diperbarui');
header('Location: ' . BASE_URL . '/admin/categories.php'); exit;
