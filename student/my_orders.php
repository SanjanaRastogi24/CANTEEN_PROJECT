<?php
require_once "../config/db.php";
require_once "../includes/auth_check.php";
require_student();
include "../includes/header.php";
include "../includes/student_nav.php";

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM orders WHERE user_id=$user_id ORDER BY created_at DESC";
$res = $conn->query($sql);

function badge_for_status($s) {
    switch($s) {
        case 'placed': return 'secondary';
        case 'accepted': return 'primary';
        case 'preparing': return 'warning';
        case 'ready': return 'info';
        case 'completed': return 'success';
        case 'cancelled': return 'danger';
        default: return 'secondary';
    }
}
?>

<h2 class="fw-bold text-dark mb-3">My Orders</h2>

<?php if ($res->num_rows == 0): ?>
  <div class="alert alert-info">No orders yet. <a href="index.php" class="alert-link">Order now</a></div>
<?php else: ?>
  <div class="card">
    <div class="card-body">
      <table class="table table-dark table-borderless align-middle mb-0">
        <thead>
          <tr>
            <th>ID</th>
            <th>Date/Time</th>
            <th>Total</th>
            <th>Payment</th>
            <th>Food Status</th>
          </tr>
        </thead>
        <tbody>
          <?php while($o = $res->fetch_assoc()): ?>
            <tr>
              <td>#<?= $o['id']; ?></td>
              <td><?= $o['created_at']; ?></td>
              <td>₹<?= $o['total_amount']; ?></td>
              <td>
                <?= strtoupper($o['payment_method']); ?>
                <span class="badge bg-<?= $o['payment_status']=='paid'?'success':'warning'; ?> ms-1">
                  <?= $o['payment_status']; ?>
                </span>
              </td>
              <td>
                <span class="badge bg-<?= badge_for_status($o['order_status']); ?>">
                  <?= ucfirst($o['order_status']); ?>
                </span>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>

<?php include "../includes/footer.php"; ?>
