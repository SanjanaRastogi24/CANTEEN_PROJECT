<?php
require_once "../config/db.php";
require_once "../includes/auth_check.php";
require_admin();
include "../includes/header.php";
include "../includes/admin_nav.php";

/* ================================
   DASHBOARD QUERIES
================================ */

// 1) Orders Today
$sql_today_orders = "
    SELECT COUNT(*) AS cnt 
    FROM orders 
    WHERE DATE(created_at) = CURDATE()
";
$today_orders = $conn->query($sql_today_orders)->fetch_assoc()['cnt'];

// 2) Revenue Today (only paid)
$sql_today_revenue = "
    SELECT COALESCE(SUM(total_amount), 0) AS sum_total
    FROM orders
    WHERE DATE(created_at) = CURDATE()
      AND payment_status = 'paid'
";
$today_revenue = $conn->query($sql_today_revenue)->fetch_assoc()['sum_total'];

// 3) Active Orders (not completed/cancelled)
$sql_active_orders = "
    SELECT COUNT(*) AS cnt
    FROM orders
    WHERE order_status IN ('placed','accepted','preparing','ready')
";
$active_orders = $conn->query($sql_active_orders)->fetch_assoc()['cnt'];
?>

<h2 class="fw-bold text-dark mb-4">Dashboard</h2>

<div class="row g-3">
  <!-- Orders Today -->
  <div class="col-md-4">
    <div class="card stat-card">
      <div class="card-body">
        <h6 class="text-secondary">Orders Today</h6>
        <h3 class="fw-bold text-dark"><?= $today_orders; ?></h3>
      </div>
    </div>
  </div>

  <!-- Revenue Today -->
  <div class="col-md-4">
    <div class="card stat-card">
      <div class="card-body">
        <h6 class="text-secondary">Revenue Today</h6>
        <h3 class="fw-bold text-warning">₹<?= $today_revenue; ?></h3>
      </div>
    </div>
  </div>

  <!-- Active Orders -->
  <div class="col-md-4">
    <div class="card stat-card">
      <div class="card-body">
        <h6 class="text-secondary">Active Orders</h6>
        <h3 class="fw-bold text-info"><?= $active_orders; ?></h3>
      </div>
    </div>
  </div>
</div>

<div class="mt-4">
  <a href="orders.php" class="btn btn-primary">View All Orders</a>
</div>

<?php include "../includes/footer.php"; ?>
