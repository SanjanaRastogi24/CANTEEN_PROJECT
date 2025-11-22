<nav class="navbar navbar-expand-lg navbar-dark mb-4 main-nav">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/canteen/admin/dashboard.php">
      <i class="fa-solid fa-gear me-2 text-info"></i>Admin Panel
    </a>
    <div class="ms-auto d-flex align-items-center">
      <span class="nav-link small text-secondary me-2">
        <?= isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : ''; ?>
      </span>
      <a href="/canteen/auth/logout.php" class="btn btn-sm btn-outline-light">Logout</a>
    </div>
  </div>
</nav>

<div class="container pb-5">
