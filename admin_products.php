<?php
include('db_connect.php');

// كود حذف منتج إذا تم الضغط على زر الحذف
if (isset($_GET['delete_id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM products WHERE id = '$id'");
    header("Location: admin_products.php");
    exit();
}

$sql = "SELECT * FROM products ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم | عرض المنتجات والمخزون</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .admin-nav { display: flex; gap: 15px; background: #2c3e50; padding: 15px; justify-content: center; }
        .admin-nav a { color: white; text-decoration: none; font-weight: bold; padding: 8px 16px; border-radius: 5px; }
        .admin-nav a.active { background: #2ecc71; }
        .table-container { padding: 30px 5%; }
        .data-table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.02); border: 1px solid #e2e8f0; }
        .data-table th { background: #34495e; color: white; padding: 12px; text-align: right; }
        .data-table td { padding: 12px; border-bottom: 1px solid #f1f5f9; }
        .data-table tr:hover { background: #f8fafc; }
        .badge-qty { padding: 4px 8px; border-radius: 4px; font-weight: bold; font-size: 0.9rem; }
    </style>
</head>
<body style="background: #f8fafc;">

    <nav class="admin-nav">
        <a href="admin_add.php"><i class="fas fa-plus-circle"></i> إضافة منتج جديد</a>
        <a href="admin_products.php" class="active"><i class="fas fa-boxes"></i> عرض المنتجات الحالية والباقية</a>
        <a href="admin_customers.php"><i class="fas fa-users"></i> عرض بيانات العملاء والطلبات</a>
        <a href="index.php" style="background: #e74c3c;"><i class="fas fa-store"></i> الخروج للمتجر الرئيسي</a>
    </nav>

    <div class="table-container">
        <h2 style="color: #2c3e50; margin-bottom: 20px;"><i class="fas fa-boxes" style="color: #3498db;"></i> جرد وإدارة المنتجات الحالية والباقية بالمخزن</h2>
        
        <table class="data-table">
            <thead>
                <tr>
                    <th>الأيقونة</th>
                    <th>اسم المنتج (عربي - إنجليزي)</th>
                    <th>القسم البرمي</th>
                    <th>السعر الحالي</th>
                    <th>الكمية المتبقية</th>
                    <th>إجراءات التحكم</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($result)): 
                        $qty = $row['quantity_in_stock'];
                        // تلوين خلفية المخزون للتحذير إذا قارب على النفاذ
                        $bg_color = ($qty > 10) ? '#e8f8f0; color: #27ae60;' : '#fdedec; color: #e74c3c;';
                    ?>
                        <tr>
                            <td style="font-size: 1.5rem;"><?php echo isset($row['image_path']) ? $row['image_path'] : '📦'; ?></td>
                            <td style="font-weight: bold; color: #2c3e50;"><?php echo htmlspecialchars($row['product_name']); ?></td>
                            <td style="color: #7f8c8d;"><?php echo htmlspecialchars($row['category']); ?></td>
                            <td style="font-weight: bold; color: #2ecc71;"><?php echo number_format($row['price_per_item'], 2); ?> ريال</td>
                            <td><span class="badge-qty" style="background: <?php echo $bg_color; ?>"><?php echo $qty; ?> حبة</span></td>
                            <td>
                                <a href="admin_products.php?delete_id=<?php echo $row['id']; ?>" onclick="return confirm('هل أنتِ متأكدة من حذف هذا المنتج نهائياً؟')" style="color: #e74c3c; text-decoration: none; font-weight: bold;">
                                    <i class="fas fa-trash-alt"></i> حذف المنتج
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center; color: #7f8c8d; font-style: italic; padding: 30px;">لا توجد منتجات مضافة في قاعدة البيانات حالياً.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>
</html>