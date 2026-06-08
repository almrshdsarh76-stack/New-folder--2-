<?php 
// تضمين ملف الاتصال بقاعدة البيانات
include('db_connect.php'); 

// جلب وتحديث عداد السلة العلوي الذكي
$total_items = '0';
$cart_count_res = mysqli_query($conn, "SELECT SUM(quantity) as total_qty FROM cart");
if ($cart_count_res) {
    $cart_count_row = mysqli_fetch_assoc($cart_count_res);
    $total_items = $cart_count_row['total_qty'] ? $cart_count_row['total_qty'] : '0';
}

// مصفوفة الأقسام الـ 10 الثابتة والموحدة مع الأيقونات والأسماء
$categories = [
    ['id' => 'candy', 'name' => 'قسم السكاكر والبطاطس', 'icon' => '🍿'],
    ['id' => 'vegetables', 'name' => 'قسم الخضروات الطازجة', 'icon' => '🥕'],
    ['id' => 'fruits', 'name' => 'قسم الفواكه الطازجة', 'icon' => '🍎'],
    ['id' => 'dairy', 'name' => 'قسم الألبان والأجبان', 'icon' => '🧀'],
    ['id' => 'bakery', 'name' => 'قسم المخبوزات والمعجنات', 'icon' => '🍞'],
    ['id' => 'grocery', 'name' => 'قسم المواد الغذائية والبقالة', 'icon' => '🥫'],
    ['id' => 'meats', 'name' => 'قسم اللحوم والدواجن', 'icon' => '🥩'],
    ['id' => 'drinks', 'name' => 'قسم العصائر والمشروبات', 'icon' => '🧃'],
    ['id' => 'frozen', 'name' => 'قسم الأطعمة المجمدة', 'icon' => '❄️'],
    ['id' => 'cleaning', 'name' => 'قسم المنظفات والعناية', 'icon' => '🧼']
];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سوبر ماركت سارة أونلاين | الأقسام الرئيسية</title>
    <link rel="icon" type="image/png" href="amagg/S.png">
    
    <!-- ربط ملف الاستايل والتصميم الخاص بكِ -->
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        /* تنسيقات شبكة الأقسام الـ 10 الكبيرة */
        .categories-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 25px;
            justify-content: center;
            padding: 40px 10%;
            background-color: #fafafa;
        }
        .category-card {
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            width: 260px;
            padding: 35px 20px;
            text-align: center;
            text-decoration: none;
            color: #2c3e50;
            box-shadow: 0 6px 15px rgba(0,0,0,0.02);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 15px;
        }
        .category-card:hover {
            transform: translateY(-8px);
            border-color: #2ecc71;
            box-shadow: 0 12px 22px rgba(46, 204, 113, 0.12);
        }
        .category-card .icon {
            font-size: 3.8rem;
        }
        .category-card h3 {
            margin: 0;
            font-size: 1.25rem;
            font-weight: bold;
            color: #2c3e50;
        }
        .enter-btn {
            background: #f1f5f9;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 0.95rem;
            color: #475569;
            font-weight: bold;
            width: 85%;
            transition: 0.2s;
            border: 1px solid #e2e8f0;
        }
        .category-card:hover .enter-btn {
            background: #2ecc71;
            color: white;
            border-color: #2ecc71;
        }
    </style>
</head>
<body>

    <!-- الهيدر الرئيسي الموحد الفخم للموقع -->
    <header class="main-header">
        <div class="logo-container">
            <span class="logo-icon">🛒</span>
            <div class="logo-text">
                <h1 class="brand-name">سارة</h1>
                <p class="brand-sub">سوبر ماركت أونلاين</p>
            </div>
        </div>

        <nav class="nav-links">
            <a href="index.php" class="nav-item active"><i class="fas fa-th-large"></i> الأقسام الرئيسية</a>
            <a href="#delivery-info" class="nav-item"><i class="fas fa-map-marked-alt"></i> حساب Tوصيل الذكي</a>
        </nav>

        <div class="cart-container">
            <a href="cart.php" class="cart-btn">
                <div class="cart-wrapper">
                    <i class="fas fa-shopping-basket"></i>
                    <span id="cart-count"><?php echo $total_items; ?></span>
                </div>
                <span class="cart-text">سلة المشتريات</span>
            </a>
        </div>
    </header>

    <!-- رسالة الترحيب العلوية -->
    <div style="text-align: center; margin-top: 50px; padding: 0 20px;">
        <h2 style="color: #2c3e50; font-size: 2.2rem; font-weight: bold;">👋 مرحباً بكِ في واجهة التسوق الذكي</h2>
        <p style="color: #64748b; font-size: 1.15rem; margin-top: 8px;">اضغطي على أي قسم بالأسفل لاستعراض بضائعه ومنتجاته بشكل جدول منظم وشراء ما تحتاجه فوراً:</p>
    </div>

    <!-- عرض كروت الأقسام العشرة الثابتة والديناميكية -->
    <div class="categories-grid">
        <?php foreach ($categories as $cat): ?>
            <a href="category_products.php?code=<?php echo $cat['id']; ?>&title=<?php echo urlencode($cat['name']); ?>" class="category-card">
                <div class="icon"><?php echo $cat['icon']; ?></div>
                <h3><?php echo $cat['name']; ?></h3>
                <div class="enter-btn">عرض جدول المنتجات ⬅️</div>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- استمارة حساب التوصيل الذكي وبيانات الزبائن الشاملة في أسفل الصفحة -->
    <section id="delivery-info" style="padding: 50px 10%; background: #f8fafc; border-top: 1px solid #e2e8f0;">
        <div class="form-container" style="max-width: 600px; margin: auto; background: white; padding: 35px; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
            <h2 style="text-align: center; color: #2c3e50; margin-bottom: 25px; font-weight: bold;"><i class="fas fa-map-marked-alt" style="color: #2ecc71;"></i> حساب التوصيل الذكي وبيانات الزبون</h2>
            
            <form action="process_order.php" method="POST">
                <div style="margin-bottom: 18px;">
                    <label style="font-weight: bold; color: #334155; display: block; margin-bottom: 5px;"><i class="fas fa-user"></i> الاسم الكامل للزبون:</label>
                    <input type="text" name="customer_name" style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px;" placeholder="اكتب الاسم الثلاثي هنا" required>
                </div>
                
                <div style="margin-bottom: 18px;">
                    <label style="font-weight: bold; color: #334155; display: block; margin-bottom: 5px;"><i class="fas fa-map-marker-alt"></i> المنطقة / المديرية:</label>
                    <input type="text" name="customer_region" style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px;" placeholder="مثال: حدة، الأصبحي، الروضة..." required>
                </div>
                
                <div style="margin-bottom: 18px;">
                    <label style="font-weight: bold; color: #334155; display: block; margin-bottom: 5px;"><i class="fas fa-home"></i> الحارة / الشارع / أقرب معلم:</label>
                    <input type="text" name="customer_street" style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px;" placeholder="اسم الحارة أو الشارع أو أقرب مسجد" required>
                </div>
                
                <div style="margin-bottom: 25px; background: #e8f8f0; padding: 18px; border-radius: 12px; border: 2px dashed #2ecc71; text-align: center;">
                    <p style="margin: 0 0 10px 0; color: #27ae60; font-weight: bold; font-size: 1.05rem;"><i class="fas fa-wallet"></i> حساب المحفظة الإلكترونية الموحد (جيب / فلوس / جوالي):</p>
                    <span style="font-size: 1.6rem; font-weight: bold; color: #1e293b; letter-spacing: 1px;">771997041</span>
                    <input type="text" name="transaction_number" style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; margin-top: 12px; text-align: center; font-weight: bold;" placeholder="أدخل رقم الإشعار أو مرجع عملية التحويل" required>
                </div>
                
                <button type="submit" style="width: 100%; background: #2ecc71; color: white; border: none; padding: 14px; border-radius: 8px; font-size: 1.15rem; font-weight: bold; cursor: pointer; transition: 0.2s; box-shadow: 0 4px 12px rgba(46, 204, 113, 0.2);">
                    <i class="fas fa-paper-plane"></i> إرسال الطلب وتأكيد التحويل المالي
                </button>
            </form>
        </div>
    </section>

</body>
</html>