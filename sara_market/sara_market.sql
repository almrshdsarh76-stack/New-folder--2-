-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 07 يونيو 2026 الساعة 17:54
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sara_market`
--

-- --------------------------------------------------------

--
-- بنية الجدول `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `category_id` varchar(50) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `category_icon` varchar(50) DEFAULT 'fas fa-box'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `categories`
--

INSERT INTO `categories` (`id`, `category_id`, `category_name`, `category_icon`) VALUES
(1, 'candy', 'قسم السكاكر والبطاطس', 'fas fa-cookie-bite'),
(2, 'vegetables', 'قسم الخضروات الطازجة', 'fas fa-carrot'),
(3, 'fruits', 'قسم الفواكه الطازجة', 'fas fa-apple-alt'),
(4, 'dairy', 'قسم الألبان والأجبان', 'fas fa-cheese'),
(5, 'bakery', 'قسم المخبوزات والمعجنات', 'fas fa-bread-slice'),
(6, 'grocery', 'قسم البقالة والمواد الغذائية', 'fas fa-mortar-pestle'),
(7, 'meats', 'قسم اللحوم والدواجن', 'fas fa-drumstick-bite'),
(8, 'drinks', 'قسم العصائر والمشروبات', 'fas fa-blender'),
(9, 'frozen', 'قسم الأطعمة المجمدة', 'fas fa-snowflake'),
(10, 'cleaning', 'قسم المنظفات والعناية', 'fas fa-pump-soap');

-- --------------------------------------------------------

--
-- بنية الجدول `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `region` varchar(255) NOT NULL,
  `street_details` text NOT NULL,
  `payment_method` varchar(100) DEFAULT 'تحويل رقمي'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `customers`
--

INSERT INTO `customers` (`id`, `full_name`, `region`, `street_details`, `payment_method`) VALUES
(1, 'ساره عبد علي مرشد', '', '', 'تحويل رقمي'),
(2, 'ساره عبد علي مرشد', '', '', 'تحويل رقمي'),
(3, 'محمد اسعد صالح', '', '', 'تحويل رقمي');

-- --------------------------------------------------------

--
-- بنية الجدول `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `transaction_number` varchar(100) NOT NULL,
  `total_order_price` decimal(10,2) DEFAULT 0.00,
  `order_status` varchar(50) DEFAULT 'بانتظار التأكيد',
  `order_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `orders`
--

INSERT INTO `orders` (`id`, `customer_id`, `transaction_number`, `total_order_price`, `order_status`, `order_date`) VALUES
(1, 1, '', 3650.00, 'قيد الانتظار', '2026-06-07 08:38:26'),
(2, 2, '', 4950.00, 'قيد الانتظار', '2026-06-07 09:01:48'),
(3, 3, '', 1050.00, 'قيد الانتظار', '2026-06-07 09:23:34');

-- --------------------------------------------------------

--
-- بنية الجدول `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `price_at_purchase` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `price_per_item` decimal(10,2) NOT NULL,
  `quantity_in_stock` int(11) DEFAULT 0,
  `total_stock_value` decimal(10,2) GENERATED ALWAYS AS (`quantity_in_stock` * `price_per_item`) STORED,
  `total_sold_quantity` int(11) DEFAULT 0,
  `total_sold_value` decimal(10,2) DEFAULT 0.00,
  `category` varchar(100) DEFAULT 'candy'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `products`
--

INSERT INTO `products` (`id`, `product_name`, `image_path`, `price_per_item`, `quantity_in_stock`, `total_sold_quantity`, `total_sold_value`, `category`) VALUES
(1, 'لحم غنمي بلدي طازج (1 كيلو)', '🥩', 14000.00, 15, 0, 0.00, 'drinks'),
(2, 'لحم بقري مفروم ممتاز (1 كيلو)', '🥩', 5500.00, 20, 0, 0.00, 'drinks'),
(3, 'دجاج مجمد برازيلي ساديا 1000ج', '🥩', 3800.00, 50, 0, 0.00, 'drinks'),
(4, 'دجاج مجمد برازيلي ساديا 800ج', '🥩', 3200.00, 40, 0, 0.00, 'drinks'),
(5, 'برجر دجاج جامبو السعيد 10 قطع', '📦', 2400.00, 25, 0, 0.00, 'drinks'),
(6, 'برجر بقري عائلي أمريكانا 20 قطعة', '📦', 4500.00, 15, 0, 0.00, 'drinks'),
(7, 'نقانق دجاج ساديا باكيت صغير', '', 850.00, 30, 0, 0.00, 'drinks'),
(8, 'سمك فيليه أبيض مجمد (1 كيلو)', '🥩', 4800.00, 12, 0, 0.00, 'drinks'),
(9, 'كفتة بقرية جاهزة للشواء (كيلو)', '🥩', 6000.00, 10, 0, 0.00, 'drinks'),
(10, 'حليب المراعي سائل طويل الأجل 1 لتر', '🥛', 1300.00, 60, 0, 0.00, 'dairy'),
(11, 'حليب المراعي سائل عبوة صغيرة 200مل', '🥛', 300.00, 150, 0, 0.00, 'dairy'),
(12, 'حليب نيدو بودرة كيس كبير 2250ج', '📦', 18500.00, 10, 0, 0.00, 'dairy'),
(13, 'حليب نيدو بودرة علبة وسط 900ج', '📦', 8200.00, 20, 0, 0.00, 'dairy'),
(14, 'حليب مكثف محلى نستله حجم كبير', '🥛', 1600.00, 40, 0, 0.00, 'dairy'),
(15, 'حليب مكثف محلى نستله حجم صغير', '🥛', 900.00, 50, 0, 0.00, 'dairy'),
(16, 'زبادي الهناء حجم عائلي كبير', '🥛', 450.00, 80, 0, 0.00, 'dairy'),
(17, 'زبادي الهناء كوب صغير مخصص', '🥛', 150.00, 200, 0, 0.00, 'dairy'),
(18, 'حقين الهناء طبيعي 1 لتر', '🥛', 700.00, 45, 0, 0.00, 'dairy'),
(19, 'لبن المراعي طازج عائلي 2 لتر', '🥛', 1900.00, 20, 0, 0.00, 'dairy'),
(20, 'جبنة بوك كاسات حجم ذهبي كبير 900ج', '🧀', 4200.00, 15, 0, 0.00, 'dairy'),
(21, 'جبنة بوك كاسات حجم وسط 500ج', '🧀', 2600.00, 30, 0, 0.00, 'dairy'),
(22, 'جبنة بوك كاسات صغير 140ج', '🧀', 950.00, 60, 0, 0.00, 'dairy'),
(23, 'جبنة كرافت شيدر علبة حديد وسط', '🧀', 1400.00, 40, 0, 0.00, 'dairy'),
(24, 'جبنة كرافت شيدر علبة حديد صغيرة', '🧀', 750.00, 80, 0, 0.00, 'dairy'),
(25, 'جبنة مثلثات أبو ولد عائلية 32 قطعة', '🧀', 1200.00, 50, 0, 0.00, 'dairy'),
(26, 'جبنة مثلثات أبو ولد وسط 24 قطعة', '🧀', 900.00, 60, 0, 0.00, 'dairy'),
(27, 'جبنة مثلثات أبو ولد صغيرة 8 قطع', '🧀', 350.00, 120, 0, 0.00, 'dairy'),
(28, 'جبنة شرائح المراعي للبرجر 400ج', '', 1800.00, 35, 0, 0.00, 'dairy'),
(29, 'جبنة شرائح المراعي ساندويش 200ج', '', 1000.00, 50, 0, 0.00, 'dairy'),
(30, 'جبنة موزاريلا مبشورة بوك 1 كيلو', '🧀', 5200.00, 12, 0, 0.00, 'dairy'),
(31, 'جبنة موزاريلا مبشورة بوك 200ج', '🧀', 1300.00, 40, 0, 0.00, 'dairy'),
(32, 'لبنة بينار تركية أصلية 400ج', '🥛', 1900.00, 25, 0, 0.00, 'dairy'),
(33, 'لبنة بينار تركية عبوة صغيرة 200ج', '🥛', 1100.00, 35, 0, 0.00, 'dairy'),
(34, 'قشطة التاج علبة ذهبية أصلية', '📦', 950.00, 70, 0, 0.00, 'dairy'),
(35, 'قشطة بوك حليبي تعديل بالزيت', '📦', 700.00, 90, 0, 0.00, 'dairy'),
(36, 'زبدة لورباك غير مملحة قالب 400ج', '📦', 3800.00, 15, 0, 0.00, 'dairy'),
(37, 'زبدة لورباك غير مملحة قالب 100ج', '📦', 1100.00, 50, 0, 0.00, 'dairy'),
(38, 'كريمة الطبخ بوك سعة 1 لتر كامل', '🥛', 4200.00, 15, 0, 0.00, 'dairy'),
(39, 'كريمة خفق بوك للحلويات 500مل', '🥛', 2400.00, 20, 0, 0.00, 'dairy'),
(40, 'تفاح سكري درجة أولى كرتون صغير', '🍎', 6500.00, 10, 0, 0.00, 'vegetables'),
(41, 'تفاح سكري منقى بالوزن (1 كيلو)', '🍎', 2400.00, 40, 0, 0.00, 'vegetables'),
(42, 'موز بلدي قطاف اليوم (1 كيلو)', '🍌', 800.00, 60, 0, 0.00, 'vegetables'),
(43, 'كرتون برتقال أفريقي للعصير كبير', '🍊', 4800.00, 15, 0, 0.00, 'vegetables'),
(44, 'برتقال عصير بالوزن طازج (كيلو)', '🍊', 900.00, 50, 0, 0.00, 'vegetables'),
(45, 'جزر بلدي طازج مغسول (1 كيلو)', '🥕', 700.00, 35, 0, 0.00, 'vegetables'),
(46, 'بطاطس بلدي حوض صعدة (1 كيلو)', '🥔', 600.00, 120, 0, 0.00, 'vegetables'),
(47, 'طماطم بلدي ناضج ممتاز (1 كيلو)', '', 900.00, 80, 0, 0.00, 'vegetables'),
(48, 'بصل أحمر بلدي مخزن جاف (كيلو)', '🧅', 500.00, 100, 0, 0.00, 'vegetables'),
(49, 'خيار قطاف الصباح محمي (1 كيلو)', '🥒', 800.00, 40, 0, 0.00, 'vegetables'),
(50, 'عنب عاصمي يمني قطف فاخر (كيلو)', '🍇', 3000.00, 25, 0, 0.00, 'vegetables'),
(51, 'فراولة طازجة علبة شفافة مخصصة', '🍓', 1400.00, 30, 0, 0.00, 'vegetables'),
(52, 'ليمون حامض بلدي أخضر (1 كيلو)', '🍋', 1200.00, 25, 0, 0.00, 'vegetables'),
(53, 'ثوم بلدي ربطة شبك مخصصة', '🧄', 600.00, 45, 0, 0.00, 'vegetables'),
(54, 'زنجبيل طازج هندي حار (كيلو)', '', 2200.00, 15, 0, 0.00, 'vegetables'),
(55, 'أرز بسمتي الشعلان كيس ملكي 10 كيلو', '📦', 18500.00, 8, 0, 0.00, 'grocery'),
(56, 'أرز بسمتي الشعلان مزة نقي 5 كيلو', '📦', 9800.00, 20, 0, 0.00, 'grocery'),
(57, 'زيت طبخ الهدى نقي سعة 5 لتر كبير', '📦', 9800.00, 15, 0, 0.00, 'grocery'),
(58, 'زيت طبخ الهدى نقي سعة 1.5 لتر وسط', '📦', 3400.00, 40, 0, 0.00, 'grocery'),
(59, 'دقيق السعيد أبيض فاخر كيس 25 كيلو', '📦', 12500.00, 10, 0, 0.00, 'grocery'),
(60, 'دقيق السعيد أبيض عبوة منزلي 10 كيلو', '📦', 5500.00, 25, 0, 0.00, 'grocery'),
(61, 'سكر السعيد أبيض نقي كيس 10 كيلو', '📦', 7800.00, 15, 0, 0.00, 'grocery'),
(62, 'سكر السعيد أبيض نقي عبوة 5 كيلو', '📦', 4200.00, 30, 0, 0.00, 'grocery'),
(63, 'صلصة طماطم المدهش كرتون كامل 24 علبة', '📦', 3600.00, 15, 0, 0.00, 'grocery'),
(64, 'صلصة طماطم المدهش حبة مفردة علبة', '', 160.00, 300, 0, 0.00, 'grocery'),
(65, 'مكرونة قودي حلزوني مغلف كبير 500ج', '📦', 800.00, 60, 0, 0.00, 'grocery'),
(66, 'مكرونة قودي سباغيتي مغلف صغير 250ج', '📦', 450.00, 100, 0, 0.00, 'grocery'),
(67, 'تونة حدائق كاليفورنيا قطعة واحدة فاخرة', '📦', 1100.00, 80, 0, 0.00, 'grocery'),
(68, 'عسل سدر يمني ملكي طبيعي (1 كيلو)', '🍯', 26000.00, 5, 0, 0.00, 'grocery'),
(69, 'بطاطس ليز عائلي ملح وخل ضخم', '🍿', 800.00, 70, 0, 0.00, 'candy'),
(70, 'شيبس تسالي كاتشب حجم صغير يدوي', '🍿', 250.00, 150, 0, 0.00, 'candy'),
(71, 'بسكويت أبو ولد الأصلي كرتون كامل', '🍪', 3400.00, 20, 0, 0.00, 'candy'),
(72, 'بسكويت أبو ولد باكت صغير مفرد', '🍪', 150.00, 400, 0, 0.00, 'candy'),
(73, 'شوكولاتة جالكسي كراميل حجم كبير', '🍫', 600.00, 120, 0, 0.00, 'candy'),
(74, 'شوكولاتة جالكسي سادة ربع الحجم', '🍫', 200.00, 250, 0, 0.00, 'candy'),
(75, 'ويفر كيت كات 4 أصابع الأصلي المستورد', '', 550.00, 90, 0, 0.00, 'candy'),
(76, 'ويفر كيت كات إصبعين حجم مخصص سناك', '', 300.00, 180, 0, 0.00, 'candy'),
(77, 'عصير راني حبيبات خوخ عائلي 1 لتر', '🥤', 1100.00, 60, 0, 0.00, 'drinks'),
(78, 'عصير راني حبيبات خوخ علبة صغيرة 240مل', '🥤', 450.00, 200, 0, 0.00, 'drinks'),
(79, 'بيبسي كولا عائلي بلاستيك ضخم 2.25 لتر', '🥤', 1300.00, 60, 0, 0.00, 'drinks'),
(80, 'بيبسي كولا علبة حديد صغيرة 330مل', '🥤', 400.00, 150, 0, 0.00, 'drinks'),
(81, 'مياه معدنية شملان كرتون 12 زجاجة كبيرة', '📦', 2400.00, 40, 0, 0.00, 'drinks'),
(82, 'مياه معدنية شملان زجاجة فردية صغيرة', '🥤', 150.00, 500, 0, 0.00, 'drinks'),
(83, 'مسحوق غسيل تايد شوالة ضخمة 5 كيلو', '🧼', 8900.00, 10, 0, 0.00, 'cleaning'),
(84, 'مسحوق غسيل تايد كيس مخصص 1 كيلو', '🧼', 2600.00, 40, 0, 0.00, 'cleaning'),
(85, 'روتي طازج بلدي (ربطة 5 حبات)', '🍞', 250.00, 100, 0, 0.00, 'bakery'),
(86, 'رغيف خبز أبيض مسطح كيس', '🍞', 300.00, 80, 0, 0.00, 'bakery'),
(87, 'خبز طاوة يمني طازج حبة كبيرة', '🍳', 200.00, 50, 0, 0.00, 'bakery'),
(88, 'كعك يمني منزلي فاخر (كيلو)', '📦', 2500.00, 15, 0, 0.00, 'bakery'),
(89, 'شابورة مخابز السعيد باكت', '🍞', 600.00, 40, 0, 0.00, 'bakery'),
(90, 'باوند كيك نحول شوكولاتة صغير', '', 150.00, 120, 0, 0.00, 'bakery'),
(91, 'كاب كيك لوزين ليمون كرتون', '📦', 1400.00, 20, 0, 0.00, 'bakery'),
(92, 'عجينة سمبوسة جاهزة غلاف لارج', '📦', 800.00, 35, 0, 0.00, 'bakery'),
(93, 'خبز التوست أبيض لوزين حجم كبير', '🍞', 750.00, 30, 0, 0.00, 'bakery'),
(94, 'أرز حوض بلدي بالوزن (1 كيلو)', '', 900.00, 150, 0, 0.00, 'grocery'),
(95, 'سكر أبيض نقي قرطاس (1 كيلو)', '📦', 450.00, 200, 0, 0.00, 'grocery'),
(96, 'شاهي كبوس أحمر باكيت صغير 25 كيس', '📦', 400.00, 80, 0, 0.00, 'grocery'),
(97, 'شاهي ربيع فرط قرطاس مله صغير', '📦', 250.00, 100, 0, 0.00, 'grocery'),
(98, 'بن يمني خولاني مطحون (ربع كيلو)', '☕', 1800.00, 40, 0, 0.00, 'grocery'),
(99, 'قشر قهوة يمني منقى قرطاس وسط', '☕', 600.00, 50, 0, 0.00, 'grocery'),
(100, 'زيت طبخ الهدى علبة صغيرة 500مل', '📦', 1100.00, 90, 0, 0.00, 'grocery'),
(101, 'مرقة دجاج ماجي مكعب فردي حبة', '', 50.00, 500, 0, 0.00, 'grocery'),
(102, 'مرقة دجاج ماجي باكت كامل 24 مكعب', '📦', 1100.00, 45, 0, 0.00, 'grocery'),
(103, 'بهارات مشكلة يمني قرطاس مله', '🧄', 350.00, 150, 0, 0.00, 'grocery'),
(104, 'كمون مطحون صافي علبة صغيرة', '🧄', 500.00, 70, 0, 0.00, 'grocery'),
(105, 'فلفل أسود مطحون قرطاس صغير', '🧄', 300.00, 80, 0, 0.00, 'grocery'),
(106, 'حلبة بلدي مطحونة قرطاس مله', '', 250.00, 120, 0, 0.00, 'grocery'),
(107, 'ملح طعام يمني نقي كيس صغير', '📦', 100.00, 300, 0, 0.00, 'grocery'),
(108, 'فاصوليا علب لونا حبة مفردة', '📦', 450.00, 140, 0, 0.00, 'grocery'),
(109, 'فول مدمس حدائق كاليفورنيا علبة', '📦', 500.00, 120, 0, 0.00, 'grocery'),
(110, 'عدس أحمر مجروش بالوزن (1 كيلو)', '📦', 950.00, 65, 0, 0.00, 'grocery'),
(111, 'خميرة فورية بيكنج بودر ظرف صغير', '', 150.00, 200, 0, 0.00, 'grocery');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `category_id` (`category_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=112;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL;

--
-- قيود الجداول `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
