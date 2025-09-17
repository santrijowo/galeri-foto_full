<?php
// includes/config.php - konfigurasi koneksi dan helper
session_start();

define('DB_HOST','127.0.0.1');
define('DB_NAME','galeri_db');
define('DB_USER','root');
define('DB_PASS','');

// Base URL (ubah jika proyek berada di subfolder)
define('BASE_URL', '/galeri-foto_full');

try{
  $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);
} catch (Exception $e){
  die('Database connection failed: '.$e->getMessage());
}

function is_logged_in(){
  return !empty($_SESSION['user_id']);
}

function require_login(){
  if(!is_logged_in()){
    header('Location: ' . BASE_URL . '/admin/login.php'); exit;
  }
}

function flash($key, $msg = null){
  if($msg === null){
    if(!empty($_SESSION['flash'][$key])){
      $m = $_SESSION['flash'][$key];
      unset($_SESSION['flash'][$key]);
      return $m;
    }
    return null;
  } else {
    $_SESSION['flash'][$key] = $msg;
  }
}
