<?php
session_start();
require_once "../config/db.php";
require_once "../includes/auth_check.php";
require_student();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit;
}

$cart = $_SESSION['cart'];
$total = 0;
foreach ($cart as $c) $total += $c['price'] * $c['qty'];

$user_id        = $_SESSION['user_id'];
$customer_name  = $conn->real_escape_string($_POST['customer_name']);
$roll_no        = $conn->real_escape_string($_POST['roll_no']);
$phone          = $conn->real_escape_string($_POST['phone']);
$payment_method = ($_POST['payment_method'] === 'online') ? 'online' : 'cash';

// FAKE payment
$payment_status = 'pending';
$transaction_id = null;

if ($payment_method === 'online') {
    // assume success
    $payment_status = 'paid';
    $transaction_id = 'FAKE-' . strtoupper(uniqid());
}

$conn->begin_transaction();
try {
    $stmt = $conn->prepare("INSERT INTO orders (user_id, customer_name, roll_no, phone, total_amount, payment_method, payment_status, order_status, transaction_id) VALUES (?,?,?,?,?,?,?,?,?)");
    $order_status = 'placed';
    $stmt->bind_param("isssdsiss",
        $user_id, $customer_name, $roll_no, $phone,
        $total, $payment_method, $payment_status,
        $order_status, $transaction_id
    );
    $stmt->execute();
    $order_id = $stmt->insert_id;
    $stmt->close();

    $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, item_id, quantity, price) VALUES (?,?,?,?)");
    foreach ($cart as $c) {
        $stmt_item->bind_param("iiid", $order_id, $c['id'], $c['qty'], $c['price']);
        $stmt_item->execute();
    }
    $stmt_item->close();

    $conn->commit();
    unset($_SESSION['cart']);
} catch (Exception $e) {
    $conn->rollback();
    die("Error processing order: " . $e->getMessage());
}

include "../includes/header.php";
include "../includes/student_nav.php";
?>

<div class="text-center mt-5">
  <i class="fa-solid fa-circle-check fa-4x text-success mb-3"></i>
  <h2 class="fw-bold text-dark">Order Placed!</h2>
  <p class="text-secondary">
    Order ID: <span class="text-warning fw-semibold">#<?= $order_id; ?></span><br>
    Show this ID at canteen counter.<br>
    Current status: <span class="badge bg-info text-dark">Placed</span><br>
    Payment: <?= strtoupper($payment_method); ?> 
    (<span class="text-<?= $payment_status === 'paid' ? 'success' : 'warning'; ?>">
        <?= $payment_status; ?>
    </span>)
  </p>
  <a href="my_orders.php" class="btn btn-primary mt-3">View My Orders</a>
</div>

<?php include "../includes/footer.php"; ?>
