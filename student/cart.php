<?php
require_once "../config/db.php";
require_once "../includes/auth_check.php";
require_student();
include "../includes/header.php";
include "../includes/student_nav.php";

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$total = 0;
?>

<h2 class="fw-bold text-dark mb-3">Your Cart</h2>

<?php if (empty($cart)): ?>
  <div class="alert alert-info">
    Your cart is empty. <a href="index.php" class="alert-link">Go to menu</a>
  </div>
<?php else: ?>
  <div class="row">
    <div class="col-lg-8">
      <div class="card mb-3">
        <div class="card-body">
          <table class="table table-dark table-borderless align-middle mb-0">
            <thead>
              <tr>
                <th>Item</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Total</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($cart as $c): 
                $line = $c['price'] * $c['qty'];
                $total += $line;
              ?>
                <tr>
                  <td><?= htmlspecialchars($c['name']); ?></td>
                  <td><?= $c['qty']; ?></td>
                  <td>₹<?= $c['price']; ?></td>
                  <td>₹<?= $line; ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card">
        <div class="card-body">
          <h5 class="fw-bold text-dark">Summary</h5>
          <p class="d-flex justify-content-between mb-1">
            <span class="text-secondary">Subtotal:</span>
            <span class="fw-semibold text-dark">₹<?= $total; ?></span>
          </p>
          <p class="text-secondary small mb-3">Estimated ready in 10–20 minutes after approval.</p>
          <a href="checkout.php" class="btn btn-primary w-100 mb-2">Proceed to Checkout</a>
          <a href="index.php" class="btn btn-outline-dark w-100 btn-sm">Add more items</a>
        </div>
      </div>
    </div>
  </div>
<?php endif; ?>

<?php include "../includes/footer.php"; ?>
