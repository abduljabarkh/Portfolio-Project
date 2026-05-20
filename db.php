<?php
// منع الانهيار بسبب أخطاء SQL الصارمة
mysqli_report(MYSQLI_REPORT_OFF);

$host = "127.0.0.1";
$dbname = "portfolio_db";

// جرب كل احتمالات المستخدمين الشائعة في XAMPP و MAMP
$users = [
    ['u' => 'root', 'p' => ''],
    ['u' => 'root', 'p' => 'root'],
    ['u' => 'admin', 'p' => '']
];

$conn = false;
foreach ($users as $user) {
    $conn = @mysqli_connect($host, $user['u'], $user['p']);
    if ($conn) break;
}

// إذا فشل الاتصال، سنستخدم وضع "العرض التجريبي" لكي لا تظهر صفحة بيضاء
if (!$conn) {
    $demo_mode = true;
} else {
    $demo_mode = false;
    mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS $dbname");
    mysqli_select_db($conn, $dbname);
    
    // إنشاء الجداول
    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS user_info (id INT PRIMARY KEY, name VARCHAR(50), bio TEXT, skills TEXT)");
    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS projects (id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(100), description TEXT)");
    
    // إدخال بياناتك
    $check = mysqli_query($conn, "SELECT * FROM user_info");
    if ($check && mysqli_num_rows($check) == 0) {
        mysqli_query($conn, "INSERT INTO user_info VALUES (1, 'عبدالجبار', 'طالب هندسة برمجيات بجامعة حائل', 'HTML, CSS, PHP, MySQL')");
    }
}
?>