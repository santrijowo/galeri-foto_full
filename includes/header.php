<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($page_title) ?></title>
  <!-- Bootstrap CSS (CDN) --> 
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold d-flex align-items-center" href="<?= BASE_URL ?>/">
      <i class="bi bi-camera me-2 text-primary"></i> GaleriFoto
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav ms-auto gap-2">
        <li class="nav-item">
          <a class="nav-link px-3 py-2 rounded-pill bg-primary text-white d-flex align-items-center" href="<?= BASE_URL ?>/">
            <i class="bi bi-images me-1"></i> Galeri
          </a>
        </li>
        <?php if(is_logged_in()): ?>
          <li class="nav-item">
            <a class="nav-link px-3 py-2 rounded-pill bg-success text-white d-flex align-items-center" href="<?= BASE_URL ?>/admin/index.php">
              <i class="bi bi-speedometer2 me-1"></i> Dashboard
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link px-3 py-2 rounded-pill bg-danger text-white d-flex align-items-center" href="<?= BASE_URL ?>/admin/logout.php">
              <i class="bi bi-box-arrow-right me-1"></i> Logout
            </a>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link px-3 py-2 rounded-pill bg-warning text-dark d-flex align-items-center" href="<?= BASE_URL ?>/admin/login.php">
              <i class="bi bi-lock-fill me-1"></i> Admin
            </a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<main class="container py-4">
