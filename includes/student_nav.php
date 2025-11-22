<?php
$cart_count = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'qty')) : 0;
?>
<nav class="navbar navbar-expand-lg navbar-dark mb-4 main-nav">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/canteen/student/index.php">
      <i class="fa-solid fa-burger me-2 text-warning"></i>Campus Canteen
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navStudent">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navStudent">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item me-3">
          <a class="nav-link" href="/canteen/student/my_orders.php">My Orders</a>
        </li>
        <li class="nav-item me-3">
          <a href="/canteen/student/cart.php" class="btn btn-sm btn-outline-light position-relative">
            <i class="fa-solid fa-cart-shopping"></i>
            <?php if ($cart_count > 0): ?>
              <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                <?= $cart_count; ?>
              </span>
            <?php endif; ?>
          </a>
        </li>
        <li class="nav-item">
          <span class="nav-link small text-secondary">
            <?= isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : ''; ?>
          </span>
        </li>
        <li class="nav-item">
          <a href="/canteen/auth/logout.php" class="btn btn-sm btn-warning ms-2">Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container pb-5">
