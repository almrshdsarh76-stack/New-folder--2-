<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sara_market";

// إنشاء الاتصال
$conn = mysqli_connect($servername, $username, $password, $dbname);

// فحص الاتصال
if (!$conn) {
    die("فشل الاتصال بقاعدة البيانات: " . mysqli_connect_error());
}

// ضبط الترميز ليدعم اللغة العربية بشكل صحيح
mysqli_set_charset($conn, "utf8");
?>