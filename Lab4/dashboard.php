<?php
require 'config.php';
require_admin();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>لوحة التحكم</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container" style="max-width:520px">
    <div class="card">
        <h1>لوحة التحكم</h1>
        <p style="text-align:center">مرحباً، <?= e($_SESSION['username']) ?></p>
        <div class="dash-grid">
            <a class="btn" href="add_product.php">انقر لإضافة منتج</a>
            <a class="btn" href="users.php">انقر لإدارة المستخدمين</a>
            <a class="btn" href="products.php">انقر لعرض المنتجات</a>
            <a class="btn btn-danger" href="logout.php">تسجيل خروج</a>
        </div>
    </div>
</div>
</body>
</html>
