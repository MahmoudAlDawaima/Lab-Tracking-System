<?php
$host = "localhost";
$user = "root";      // اسم المستخدم الافتراضي
$pass = "";          // الباسورد الافتراضي (بيكون فاضي)
$dbname = "lab_tracking"; // اسم قاعدة البيانات تبعتك

// إنشاء الاتصال
$conn = new mysqli($host, $user, $pass, $dbname);

// فحص الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

// دعم اللغة العربية
$conn->set_charset("utf8mb4");
?>