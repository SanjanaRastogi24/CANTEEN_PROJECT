<?php
require_once "../config/db.php";
require_once "../includes/auth_check.php";
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id       = (int)$_POST['order_id'];
    $payment_status = $_POST['payment_status'];
    $order_status   = $_POST['order_status'];

    $allowed_pay = ['pending','paid','failed'];
    $allowed_ord = ['placed','accepted','preparing','ready','completed','cancelled'];

    if (!in_array($payment_status, $allowed_pay) || !in_array($order_status, $allowed_ord)) {
        header("Location: orders.php");
        exit;
    }

    $stmt = $conn->prepare("UPDATE orders SET payment_status=?, order_status=? WHERE id=?");
    $stmt->bind_param("ssi", $payment_status, $order_status, $order_id);
    $stmt->execute();
    $stmt->close();
}

header("Location: orders.php");
exit;
