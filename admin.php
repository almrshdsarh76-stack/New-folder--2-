<?php
include('db_connect.php');

// معالجة إضافة صنف جديد
if (isset($_POST['add_product'])) {
    $p_name = mysqli_real_escape_string($conn, $_POST['p_name']);
    $p_price = floatval($_POST['p_price']);
    $p_qty = intval($_POST['p_qty']);
    $p_category = mysqli_real_escape_string($conn, $_POST['p_category']); // ميزة تصنيف الأقسام العشَرة الجديدة

    $sql = "INSERT INTO products (product_name, price_per_item, quantity_in_stock, category) VALUES ('$p_name', $p_price, $p_qty, '$p_category')";
    mysqli_query($conn, $sql);
    header("Location: admin.php");
    exit();
}

// جلب المنتجات الحالية للعرض في لوحة الجرد
$products_res = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة تحكم السوبرماركت</title>
    <style>
        body { font-family: sans-serif; background: #f4f6f9; padding: 20px; }
        .box { background: white; padding: 20px; border-radius: 8px; max-width: 1000px; margin: 20px auto; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        .form-inline { display: flex; flex-wrap: wrap; gap: 15px; align-items: flex-end; }
        .form-group { display: flex; flex-direction: column; gap: 5px; }
        input, select { padding: 8px; border: 1px solid #ccc; border-radius: 4px; min-width: 150px; }
        button { background: #2ecc71; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; text-align: right; }
        th, td { padding: 10px; border-bottom: 1px solid #eee; }
        th { background: #f1f5f9; }
    </style>
</head>
<body>

    <div class="box">
        <h2>⚙️ لوحة تحكم السوبرماركت (الإدارة)</h2>
        <hr>
        <h3>➕ إضافة بضاعة جديدة للمخزن:</h3>
        <form action="admin.php" method="POST" class="form-inline">
            <div class="form-group">
                <label>اسم المنتج / البضاعة:</label>
                <input type="text" name="p_name" placeholder="مثال: بطاطس ليز" required>
            </div>
            <div class="form-group">
                <label>سعر الحبة الواحدة (ريال):</label>
                <input type="number" step="0.01" name="p_price" placeholder="500" required>
            </div>
            <div class="form-group">
                <label>الكمية المضافة للمخزن:</label>
                <input type="number" name="p_qty" placeholder="100" required>
            </div>
            <div class="form-group">
                <label>قسم التصنيف في المتجر:</label>
                <select name="p_category" required>
                    <option value="candy">قسم السكاكر والبطاطس</option>
                    <option value="vegetables">قسم الخضروات</option>
                    <option value="fruits">قسم الفواكه</option>
                    <option value="dairy">قسم الألبان والأجبان</option>
                    <option value="bakery">قسم المخبوزات والمعجنات</option>
                    <option value="grocery">قسم المواد الغذائية والبقالة</option>
                    <option value="meats">قسم اللحوم والدواجن</option>
                    <option value="drinks">قسم العصائر والمشروبات</option>
                    <option value="frozen">قسم الأطعمة المجمدة</option>
                    <option value="cleaning">قسم المنظفات وأدوات العناية</option>
                </select>
            </div>
            <button type="submit" name="add_product">💾 حفظ البضاعة</button>
        </form>
    </div>

    <div class="box">
        <h3>📊 جرد المخازن والمبيعات الحالية</h3>
        <table>
            <tr>
                <th>رقم المنتج</th>
                <th>اسم البضاعة</th>
                <th>القسم</th>
                <th>سعر الحبة</th>
                <th>الكمية بالمخزن</th>
                <th>إجمالي القيمة</th>
            </tr>
            <?php while($row = mysqli_fetch_assoc($products_res)) { ?>
            <tr>
                <td>#<?php echo $row['id']; ?></td>
                <td><b><?php echo htmlspecialchars($row['product_name']); ?></b></td>
                <td><?php echo htmlspecialchars($row['category']); ?></td>
                <td><?php echo number_format($row['price_per_item'], 2); ?> ريال</td>
                <td><span style="background: #e1f5fe; padding: 3px 8px; border-radius: 4px;"><?php echo $row['quantity_in_stock']; ?> حبة</span></td>
                <td><?php echo number_format($row['price_per_item'] * $row['quantity_in_stock'], 2); ?> ريال</td>
            </tr>
            <?php } ?>
        </table>
    </div>

</body>
</html>