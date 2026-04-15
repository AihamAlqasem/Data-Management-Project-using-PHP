<?php
// config.php - تعديل القيم حسب إعدادك
ini_set('display_errors', 1);
error_reporting(E_ALL);

$host = '127.0.0.1';
$db   = 'project';   // غيّر اسم قاعدة البيانات
$user = 'root';
$pass = '';             // كلمة السر إن وُجدت
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
  PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
  $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
  // أثناء التطوير أبقي الرسالة، لاحقًا اخفيها
  exit('Database connection failed: ' . $e->getMessage());
}
