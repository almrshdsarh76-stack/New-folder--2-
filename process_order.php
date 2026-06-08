<?php
include('db_connect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $c_name = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $c_region = mysqli_real_escape_string($conn, $_POST['customer_region']);
    $c_street = mysqli_real_escape_string($conn, $_POST['customer_street']);
    $tx_num = mysqli_real_escape_string($conn, $_POST['transaction_number']);

    // 1. حساب إجمالي سعر الطلب من السلة الحالية قبل الترحيل
    $total_price = 0;
    $cart_res = mysqli_query($conn, "SELECT cart.quantity, products.id as pid, products.price_per_item FROM cart JOIN products ON cart.product_id = products.id");
    
    if (mysqli_num_rows($cart_res) == 0) {
        echo "<script>alert('سلة المشتريات فارغة! يرجى إضافة منتجات أولاً.'); window.location.href='index.php';</script>";
        exit();
    }

    // 2. إدخال بيانات الزبون الجديد في جدول العملاء
    mysqli_query($conn, "INSERT INTO customers (full_name, region, street_details) VALUES ('$c_name', '$c_region', '$c_street')");
    $customer_id = mysqli_insert_id($conn);

    // تجميع مصفوفة السلة وحساب الحساب الإجمالي
    $items_data = [];
    while ($row = mysqli_fetch_assoc($cart_res)) {
        $total_price += ($row['quantity'] * $row['price_per_item']);
        $items_data[] = $row;
    }

    // 3. إنشاء الفاتورة المعتمدة في جدول الفواتير orders
    mysqli_query($conn, "INSERT INTO orders (customer_id, transaction_number, total_order_price) VALUES ($customer_id, '$tx_num', $total_price)");
    $order_id = mysqli_insert_id($conn);

    // 4. ترحيل الأصناف لجدول تفاصيل المبيعات وتحديث كميات المخزن فوراً
    foreach ($items_data as $item) {
        $pid = $item['pid'];
        $qty = $item['quantity'];
        $price = $item['price_per_item'];

        mysqli_query($conn, "INSERT INTO order_items (order_id, product_id, quantity, price_at_purchase) VALUES ($order_id, $pid, $qty, $price)");
        mysqli_query($conn, "UPDATE products SET quantity_in_stock = quantity_in_stock - $qty WHERE id = $pid");
    }

    // 5. تفريغ سلة المشتريات المؤقتة تماماً لبدء طلب جديد
    mysqli_query($conn, "DELETE FROM cart");

    echo "<script>alert('🎉 تم إرسال طلبك وحفظ بياناتك بنجاح! جاري مطابقة رقم الحوالة من قبل الإدارة.'); window.location.href='index.php';</script>";
}
?>