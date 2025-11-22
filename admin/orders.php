<?php
require_once "../config/db.php";
require_once "../includes/auth_check.php";
require_admin();
include "../includes/header.php";
include "../includes/admin_nav.php";

$sql = "SELECT * FROM orders ORDER BY created_at DESC";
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

<h2 class="fw-bold text-dark mb-3">All Orders</h2>

<div class="card">
  <div class="card-body">
    <table class="table table-dark table-borderless align-middle mb-0">
      <thead>
        <tr>
          <th>ID</th>
          <th>Student</th>
          <th>Contact</th>
          <th>Total</th>
          <th>Payment</th>
          <th>Food Status</th>
          <th>Update</th>
        </tr>
      </thead>
      <tbody>
        <?php while($o = $res->fetch_assoc()): ?>
          <tr>
            <td>#<?= $o['id']; ?></td>
            <td><?= htmlspecialchars($o['customer_name']); ?><br>
                <small class="text-secondary"><?= htmlspecialchars($o['roll_no']); ?></small>
            </td>
            <td><?= htmlspecialchars($o['phone']); ?><br>
                <small class="text-secondary"><?= $o['created_at']; ?></small>
            </td>
            <td>₹<?= $o['total_amount']; ?></td>
            <td>
              <?= strtoupper($o['payment_method']); ?>
              <form method="post" action="update_order.php" class="mt-1">
                <input type="hidden" name="order_id" value="<?= $o['id']; ?>">
                <select name="payment_status" class="form-select form-select-sm">
                  <option value="pending" <?= $o['payment_status']=='pending'?'selected':''; ?>>pending</option>
                  <option value="paid" <?= $o['payment_status']=='paid'?'selected':''; ?>>paid</option>
                  <option value="failed" <?= $o['payment_status']=='failed'?'selected':''; ?>>failed</option>
                </select>
            </td>
            <td>
              <span class="badge bg-<?= badge_for_status($o['order_status']); ?> mb-1">
                <?= ucfirst($o['order_status']); ?>
              </span>
              <select name="order_status" class="form-select form-select-sm">
                <?php
                $options = ['placed','accepted','preparing','ready','completed','cancelled'];
                foreach ($options as $opt): ?>
                  <option value="<?= $opt; ?>" <?= $o['order_status']==$opt?'selected':''; ?>>
                    <?= ucfirst($opt); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </td>
            <td>
                <button class="btn btn-sm btn-primary mt-2">Save</button>
              </form>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include "../includes/footer.php"; ?>
