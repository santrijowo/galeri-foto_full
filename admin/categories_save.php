<?php
require_once __DIR__ . '/../includes/config.php';
require_login();
$name = trim($_POST['name'] ?? '');
if(!$name){ flash('success','Nama kategori kosong'); header('Location: ' . BASE_URL . '/admin/categories.php'); exit; }
$slug = strtolower(preg_replace('/[^a-z0-9]+/','-', $name));
$pdo->prepare('INSERT INTO categories (name, slug, created_at) VALUES (?,?,NOW())')->execute([$name, $slug]);
flash('success','Kategori ditambahkan');
header('Location: ' . BASE_URL . '/admin/categories.php'); exit;
