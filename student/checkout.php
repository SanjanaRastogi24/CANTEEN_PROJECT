<?php
require_once "../config/db.php";
require_once "../includes/auth_check.php";
require_student();
include "../includes/header.php";
include "../includes/student_nav.php";

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
if (empty($cart)) {
    header("Location: index.php");
    exit;
}
$total = 0;
foreach ($cart as $c) $total += $c['price'] * $c['qty'];
?>

<h2 class="fw-bold text-dark mb-3">Checkout</h2>

<div class="row">
  <div class="col-lg-7">
    <div class="card mb-3">
      <div class="card-body">
        <form method="post" action="payment_process.php">
          <div class="mb-3">
            <label class="form-label text-secondary">Name</label>
            <input type="text" name="customer_name" class="form-control" required value="<?= htmlspecialchars($_SESSION['user_name']); ?>">
          </div>
          <div class="mb-3">
            <label class="form-label text-secondary">Roll No</label>
            <input type="text" name="roll_no" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label text-secondary">Phone</label>
            <input type="text" name="phone" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label text-secondary">Payment Method</label>
            <div class="form-check">
              <input class="form-check-input" type="radio" name="payment_method" id="cash" value="cash" checked>
              <label class="form-check-label" for="cash">
                Cash at Counter
              </label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="radio" name="payment_method" id="online" value="online">
              <label class="form-check-label" for="online">
                Online Payment (Demo)
              </label>
            </div>
            <small class="text-secondary">
              Online me abhi demo (fake gateway) hai – project ke liye enough hai.
            </small>
          </div>

          <button type="submit" class="btn btn-primary w-100">Confirm & Place Order</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="card">
      <div class="card-body">
        <h5 class="fw-bold text-dark">Order Summary</h5>
        <ul class="list-group list-group-flush">
          <?php foreach ($cart as $c): ?>
            <li class="list-group-item bg-transparent text-dark d-flex justify-content-between">
              <span><?= htmlspecialchars($c['name']); ?> × <?= $c['qty']; ?></span>
              <span>₹<?= $c['price'] * $c['qty']; ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
        <hr>
        <div class="d-flex justify-content-between align-items-center">
          <span class="text-secondary">Total</span>
          <span class="fw-bold text-warning fs-5">₹<?= $total; ?></span>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include "../includes/footer.php"; ?>
