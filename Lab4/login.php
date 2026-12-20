<?php
require 'config.php';

if (is_logged_in()) { header('Location: index.php'); exit; }

$error_msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $user_input = trim($_POST['username'] ?? '');
    $pass_input = $_POST['password'] ?? '';

    $query = $db->prepare('SELECT * FROM users WHERE username = ?');
    $query->execute([$user_input]);
    $account = $query->fetch();

    if ($account && password_verify($pass_input, $account['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $account['id'];
        $_SESSION['username'] = $account['username'];
        $_SESSION['role'] = $account['role'];
        // admin -> لوحة التحكم | enduser -> واجهة المنتجات فقط
        header('Location: ' . ($account['role'] === 'admin' ? 'dashboard.php' : 'products.php'));
        exit;
    }
    $error_msg = 'اسم المستخدم أو كلمة السر غير صحيحة';
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تسجيل الدخول</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container" style="max-width:420px">
    <div class="card">
        <h2>تسجيل الدخول</h2>
        <?php if ($error_msg): ?><div class="msg err"><?= e($error_msg) ?></div><?php endif; ?>
        <form method="post">
            <?= csrf_field() ?>
            <label>اسم المستخدم</label>
            <input type="text" name="username" required autofocus>
            <label>كلمة السر</label>
            <input type="password" name="password" required>
            <button class="btn" type="submit">دخول</button>
        </form>
    </div>
</div>
</body>
</html>
