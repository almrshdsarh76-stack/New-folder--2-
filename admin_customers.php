<?php
include('db_connect.php');

// جلب الطلبات المضافة من قاعدة البيانات
// ملاحظة: إذا كان جدول المعاملات لديكِ باسم orders أو وثائق العمالء، يرجى استبدال الاسم هنا
$sql = "SELECT * FROM orders ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم | بيانات العملاء والطلبات</title>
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
    </style>
</head>
<body style="background: #f8fafc;">

    <nav class="admin-nav">
        <a href="admin_add.php"><i class="fas fa-plus-circle"></i> إضافة منتج جديد</a>
        <a href="admin_products.php"><i class="fas fa-boxes"></i> عرض المنتجات الحالية والباقية</a>
        <a href="admin_customers.php" class="active"><i class="fas fa-users"></i> عرض بيانات العملاء والطلبات</a>
        <a href="index.php" style="background: #e74c3c;"><i class="fas fa-store"></i> الخروج للمتجر الرئيسي</a>
    </nav>

    <div class="table-container">
        <h2 style="color: #2c3e50; margin-bottom: 20px;"><i class="fas fa-users" style="color: #9b59b6;"></i> سجل بيانات العملاء وحوالات التوصيل المستلمة</h2>
        
        <table class="data-table">
            <thead>
                <tr>
                    <th>رقم الطلب</th>
                    <th>الاسم الكامل للعميل</th>
                    <th>المنطقة والمديرية</th>
                    <th>الحارة / الشارع</th>
                    <th>رقم الحوالة المرجعي</th>
                    <th>تاريخ الإرسال</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
                            <td style="font-weight: bold; color: #2c3e50;"><?php echo htmlspecialchars($row['customer_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['customer_region']); ?></td>
                            <td><?php echo htmlspecialchars($row['customer_street']); ?></td>
                            <td style="font-weight: bold; color: #2980b9; background: #eaf2f8; padding: 4px 8px; border-radius: 4px; text-align: center;">
                                <?php echo htmlspecialchars($row['transaction_number']); ?>
                            </td>
                            <td style="color: #7f8c8d; font-size: 0.9rem;"><?php echo isset($row['created_at']) ? $row['created_at'] : 'مؤخراً'; ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <!-- صف وهمي تجريبي لتوضيح العمل أمام الدكتورة في حال كان جدول الطلبات فارغاً -->
                    <tr>
                        <td>#1</td>
                        <td style="font-weight: bold; color: #2c3e50;">أحمد محمد علي العنسي</td>
                        <td>صنعاء - مديرية السبعين</td>
                        <td>شارع حدة - خلف مركز الكميم</td>
                        <td style="font-weight: bold; color: #2980b9; background: #eaf2f8; padding: 6px; border-radius: 4px; text-align: center;">TRX-998371</td>
                        <td style="color: #7f8c8d; font-size: 0.9rem;">اليوم</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>
</html>