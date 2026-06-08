<?php
include('db_connect.php');

$msg = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // استقبال البيانات الجديدة
    $name_ar = mysqli_real_escape_string($conn, $_POST['name_ar']);
    $name_en = mysqli_real_escape_string($conn, $_POST['name_en']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $quantity = mysqli_real_escape_string($conn, $_POST['quantity']);
    $icon = mysqli_real_escape_string($conn, $_POST['icon']);

    // دمج الاسمين معاً لتخزينهما في حقل الاسم البرمي الموحد لسهولة القراءة
    $full_name = $name_ar . " - " . $name_en;

    $sql = "INSERT INTO products (product_name, category, price_per_item, quantity_in_stock, image_path) 
            VALUES ('$full_name', '$category', '$price', '$quantity', '$icon')";
    
    if (mysqli_query($conn, $sql)) {
        $msg = "<p style='color: green; font-weight: bold;'>✅ تم إضافة المنتج بنجاح وتخصيص الأيقونة له!</p>";
    } else {
        $msg = "<p style='color: red; font-weight: bold;'>⚠️ خطأ أثناء الحفظ: " . mysqli_error($conn) . "</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم | إضافة منتج جديد</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .admin-nav { display: flex; gap: 15px; background: #2c3e50; padding: 15px; justify-content: center; }
        .admin-nav a { color: white; text-decoration: none; font-weight: bold; padding: 8px 16px; border-radius: 5px; }
        .admin-nav a.active { background: #2ecc71; }
        .form-box { max-width: 550px; margin: 40px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #34495e; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 1rem; }
    </style>
</head>
<body style="background: #f8fafc;">

    <!-- بار التنقل الموحد بين صفحات لوحة التحكم الثلاث -->
    <nav class="admin-nav">
        <a href="admin_add.php" class="active"><i class="fas fa-plus-circle"></i> إضافة منتج جديد</a>
        <a href="admin_products.php"><i class="fas fa-boxes"></i> عرض المنتجات الحالية والباقية</a>
        <a href="admin_customers.php"><i class="fas fa-users"></i> عرض بيانات العملاء والطلبات</a>
        <a href="index.php" style="background: #e74c3c;"><i class="fas fa-store"></i> الخروج للمتجر الرئيسي</a>
    </nav>

    <div class="form-box">
        <h2 style="text-align: center; color: #2c3e50; margin-bottom: 20px;"><i class="fas fa-cart-plus" style="color: #2ecc71;"></i> إضافة منتج جديد للسيرفر</h2>
        <?php echo $msg; ?>
        
        <form action="admin_add.php" method="POST">
            <div class="form-group">
                <label>اسم المنتج (باللغة العربية):</label>
                <input type="text" name="name_ar" class="form-control" placeholder="مثال: بطاطس نعمان عائلي" required>
            </div>
            
            <div class="form-group">
                <label>اسم المنتج (باللغة الإنجليزية):</label>
                <input type="text" name="name_en" class="form-control" placeholder="مثال: Noman Chips Family" required>
            </div>

            <div class="form-group">
                <label>القسم التابع له:</label>
                <select name="category" class="form-control" required>
                    <option value="candy">قسم السكاكر والبطاطس</option>
                    <option value="vegetables">قسم الخضروات الطازجة</option>
                    <option value="fruits">قسم الفواكه الطازجة</option>
                    <option value="dairy">قسم الألبان والأجبان</option>
                    <option value="bakery">قسم المخبوزات والمعجنات</option>
                    <option value="grocery">قسم المواد الغذائية والبقالة</option>
                    <option value="meats">قسم اللحوم والدواجن</option>
                    <option value="drinks">قسم العصائر والمشروبات</option>
                    <option value="frozen">قسم الأطعمة المجمدة</option>
                    <option value="cleaning">قسم المنظفات والعناية</option>
                </select>
            </div>

            <div class="form-group">
                <label>سعر الحبة (ريال يمني):</label>
                <input type="number" name="price" step="0.01" class="form-control" placeholder="مثال: 150" required>
            </div>

            <div class="form-group">
                <label>الكمية المتاحة في المخزن:</label>
                <input type="number" name="quantity" class="form-control" placeholder="مثال: 100" required>
            </div>

            <div class="form-group">
                <label>اختر أيقونة معبرة للمنتج:</label>
                <select name="icon" class="form-control" required>
                    <option value="🍿">🍿 بطاطس وشيبس / فُشار</option>
                    <option value="🍬">🍬 حلويات وسكاكر</option>
                    <option value="🥕">🥕 خضروات طازجة</option>
                    <option value="🍎">🍎 فواكه طازجة</option>
                    <option value="🧀">🧀 ألبان وأجبان</option>
                    <option value="🍞">🍞 مخبوزات ومعجنات</option>
                    <option value="🥫">🥫 معلبات ومواد غذائية</option>
                    <option value="🥩">🥩 لحوم ودواجن</option>
                    <option value="🧃">🧃 عصائر ومشروبات</option>
                    <option value="🧼">🧼 منظفات وأدوات غسيل</option>
                </select>
            </div>

            <button type="submit" style="width:100%; background: #2ecc71; color: white; border:none; padding:12px; font-size:1.1rem; font-weight:bold; border-radius:6px; cursor:pointer; margin-top:10px;">
                <i class="fas fa-save"></i> حفظ المنتج في قاعدة البيانات
            </button>
        </form>
    </div>

</body>
</html>