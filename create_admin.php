<?php
require_once "includes/config.php";

// cek apakah sudah ada admin
$stmt = $pdo->query("SELECT id FROM users LIMIT 1");
if ($stmt->fetch()) {
    header("Location: admin/login.php");
    exit;
}

$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // hash password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // insert ke database
    $stmt = $pdo->prepare("INSERT INTO users (username, password_hash, ) VALUES (?, ?)");
    if ($stmt->execute([$username, $password_hash])) {
        $message = "✅ Admin berhasil dibuat! <a href='admin/login.php'>Login di sini</a>";
    } else {
        $message = "❌ Gagal membuat admin.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Buat Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="d-flex justify-content-center align-items-center vh-100 bg-light">
  <div class="card shadow-lg p-4" style="width: 400px;">
    <h3 class="text-center mb-3">Buat Admin</h3>
    <?php if ($message): ?>
      <div class="alert alert-info"><?php echo $message; ?></div>
    <?php else: ?>
      <form method="post">
        <div class="mb-3">
          <label>Username</label>
          <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Buat Admin</button>
      </form>
    <?php endif; ?>
  </div>
</body>
</html>
