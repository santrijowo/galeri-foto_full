<?php
  require_once __DIR__ . '/../includes/config.php';
  if(is_logged_in()) header('Location: ' . BASE_URL . '/admin/index.php');
  $page_title = 'Login Admin';
  require_once __DIR__ . '/../includes/header.php';
  $error = isset($_GET['error']);
?>

<!-- Wrapper background full -->
<div class="login-page d-flex align-items-center justify-content-center">
  <div class="col-11 col-sm-8 col-md-6 col-lg-4"> <!-- Kotak max 400px -->
    <!-- Kotak login transparan bergaya kaca -->
    <div class="card shadow-lg border-0 login-box">
      <div class="card-body p-4">
        <h3 class="fw-bold text-center mb-4">👋 Selamat Datang Admin</h3>

        <?php if($error): ?>
          <div class="alert alert-danger shadow-sm">
            Email atau password salah.
          </div>
        <?php endif; ?>

        <form method="post" action="<?= BASE_URL ?>/admin/login_action.php">
          <div class="mb-3 input-group">
            <span class="input-group-text bg-primary text-white">
              <i class="bi bi-envelope-fill"></i>
            </span>
            <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan Email" required>
          </div>
          <div class="mb-3 input-group">
            <span class="input-group-text bg-primary text-white">
              <i class="bi bi-lock-fill"></i>
            </span>
            <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan Password" required>
          </div>
          <div class="d-grid">
            <button class="btn btn-glow fw-bold" type="submit">
              <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<style>
  /* Full background bintang */
  body, html {
    height: 100%;
    margin: 0;
  }

  main.container {
    max-width: 100% !important;
    padding: 0 !important;
    margin: 0 !important;
  }

  .login-page {
    min-height: 100vh;
    background: radial-gradient(circle at top left, #1a1c2c, #090a0f);
    position: relative;
    overflow: hidden;
  }

  /* Bintang bergerak */
  .login-page::before, .login-page::after {
    content: "";
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: transparent url('https://www.transparenttextures.com/patterns/stardust.png') repeat;
    animation: starMove 100s linear infinite;
    pointer-events: none;   /* ✅ tidak menghalangi klik */
    z-index: 0;             /* ✅ background tetap di bawah */
  }
  .login-page::after {
    animation-duration: 180s;
    opacity: 0.5;
  }

  @keyframes starMove {
    from { transform: translate(0,0); }
    to { transform: translate(1000px,1000px); }
  }

  /* Kotak login dengan efek kaca (glassmorphism) */
  .login-box {
    position: relative;
    z-index: 1; /* ✅ supaya di atas background */
    border-radius: 15px;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 255, 255, 0.3);
    color: #fff;
  }

  .login-box h3 {
    color: #fff;
  }

  .btn-glow {
    background: linear-gradient(45deg, #06b6d4, #3b82f6, #6366f1);
    color: #fff;
    border: none;
    padding: 12px;
    font-size: 16px;
    transition: all 0.3s ease-in-out;
  }
  .btn-glow:hover {
    background: linear-gradient(45deg, #6366f1, #3b82f6, #06b6d4);
    box-shadow: 0 0 18px rgba(99, 102, 241, 0.8);
    color: #fff;
  }

  .form-control {
    border-radius: 8px;
  }
  .input-group-text {
    border-radius: 8px 0 0 8px;
  }
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
