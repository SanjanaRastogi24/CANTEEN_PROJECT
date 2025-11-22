<?php
session_start();
require_once "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_id = (int)$_POST['item_id'];
    $qty = max(1, (int)$_POST['quantity']);

    $result = $conn->query("SELECT * FROM items WHERE id=$item_id AND is_available=1");
    if ($result && $result->num_rows === 1) {
        $item = $result->fetch_assoc();
        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

        if (isset($_SESSION['cart'][$item_id])) {
            $_SESSION['cart'][$item_id]['qty'] += $qty;
        } else {
            $_SESSION['cart'][$item_id] = [
                'id'   => $item['id'],
                'name' => $item['name'],
                'price'=> $item['price'],
                'qty'  => $qty
            ];
        }
    }
}
header("Location: /canteen/student/cart.php");
exit;
