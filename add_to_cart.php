<?php
include('db_connect.php');
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);
    $check = mysqli_query($conn, "SELECT * FROM cart WHERE product_id = $product_id");
    if (mysqli_num_rows($check) > 0) {
        mysqli_query($conn, "UPDATE cart SET quantity = quantity + $quantity WHERE product_id = $product_id");
    } else {
        mysqli_query($conn, "INSERT INTO cart (product_id, quantity) VALUES ($product_id, $quantity)");
    }
    echo "<script>alert('📥 تم الإضافة بنجاح!'); window.location.href='index.php';</script>";
}
?>