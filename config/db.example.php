<?php
// انسخ هذا الملف إلى config/db.php ثم أدخل بيانات قاعدة البيانات الخاصة بك
$host = 'localhost';
$dbname = 'castellina_db';
$username = 'root';
$password = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (\PDOException $e) {
    die('<div style="direction:rtl; font-family:Tahoma; padding:20px; background:#fee2e2; color:#991b1b; border-radius:8px; margin:20px;">
            <strong>خطأ في الاتصال بقاعدة البيانات:</strong> يرجى نسخ <code>config/db.example.php</code> إلى <code>config/db.php</code> وتحديث بيانات الاتصال.
         </div>');
}
