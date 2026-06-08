<?php
include('db_connect.php');
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM cart WHERE id = $id");
    header("Location: cart.php"); exit();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>سلة التسوق</title>
</head>
<body style="font-family:sans-serif; background:#f4f6f9; padding:30px;">
    <div style="max-width:700px; margin:0 auto; background:white; padding:20px; border-radius:8px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
        <h2>🛒 محتويات سلة مشترياتك الحالية</h2>
        <table style="width:100%; text-align:right; border-collapse:collapse; margin-top: 20px;">
            <tr style="background:#f1f5f9; height: 40px;"><th>البضاعة</th><th>الكمية</th><th>السعر</th><th>إجراء</th></tr>
            <?php
            $total = 0;
            $res = mysqli_query($conn, "SELECT cart.id, cart.quantity, products.product_name, products.price_per_item FROM cart JOIN products ON cart.product_id = products.id");
            while($row = mysqli_fetch_assoc($res)) {
                $sub = $row['quantity'] * $row['price_per_item']; $total += $sub;
                echo "<tr style='height: 40px; border-bottom: 1px solid #eee;'><td>{$row['product_name']}</td><td>{$row['quantity']}</td><td>{$sub} ريال</td><td><a href='cart.php?delete={$row['id']}' style='color:red; text-decoration:none; font-weight:bold;'>حذف</a></td></tr>";
            }
            ?>
        </table>
        <h3 style="margin: 25px 0;