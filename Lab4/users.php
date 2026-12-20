<?php
require 'config.php';
require_admin();

$error_msg = $success_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $form_action = $_POST['action'] ?? 'add';

    if ($form_action === 'delete') {
        $target_id = (int)($_POST['id'] ?? 0);
        if ($target_id === (int)$_SESSION['user_id']) {
            $error_msg = 'لا يمكنك حذف حسابك الحالي';
        } else {
            $db->prepare('DELETE FROM users WHERE id = ?')->execute([$target_id]);
            $success_msg = 'تم حذف المستخدم';
        }
    } else {
        $user_input = trim($_POST['username'] ?? '');
        $pass_input = $_POST['password'] ?? '';
        $user_role  = $_POST['role'] ?? '';

        if ($user_input === '' || $pass_input === '') {
            $error_msg = 'يرجى تعبئة اسم المستخدم وكلمة السر';
        } elseif (!in_array($user_role, ['admin', 'enduser'], true)) {
            $error_msg = 'نوع الحساب غير صحيح';
        } elseif (strlen($pass_input) < 6) {
            $error_msg = 'كلمة السر يجب ألا تقل عن 6 أحرف';
        } else {
            $check_query = $db->prepare('SELECT id FROM users WHERE username = ?');
            $check_query->execute([$user_input]);
            if ($check_query->fetch()) {
                $error_msg = 'اسم المستخدم موجود مسبقاً';
            } else {
                $db->prepare('INSERT INTO users (username, password, role) VALUES (?, ?, ?)')
                    ->execute([$user_input, password_hash($pass_input, PASSWORD_DEFAULT), $user_role]);
                $success_msg = 'تم إنشاء الحساب بنجاح';
            }
        }
    }
}

$users_list = $db->query('SELECT id, username, role FROM users ORDER BY id')->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>إدارة المستخدمين</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container" style="max-width:600px">
    <div class="card">
        <h2>إدارة المستخدمين</h2>
        <?php if ($error_msg): ?><div class="msg err"><?= e($error_msg) ?></div><?php endif; ?>
        <?php if ($success_msg): ?><div class="msg ok"><?= e($success_msg) ?></div><?php endif; ?>

        <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="add">

            <label>اسم المستخدم</label>
            <input type="text" name="username" required>

            <label>كلمة السر</label>
            <input type="password" name="password" required minlength="6">

            <label>نوع الحساب</label>
            <select name="role">
                <option value="admin">admin</option>
                <option value="enduser" selected>enduser</option>
            </select>

            <button class="btn" type="submit">حفظ</button>
            <a class="btn btn-gray" href="dashboard.php">رجوع</a>
        </form>

        <h2 style="margin-top:30px">قائمة المستخدمين</h2>
        <table>
            <thead><tr><th>اسم المستخدم</th><th>نوع الحساب</th><th>إجراء</th></tr></thead>
            <tbody>
            <?php foreach ($users_list as $user_row): ?>
                <tr>
                    <td><?= e($user_row['username']) ?></td>
                    <td><?= e($user_row['role']) ?></td>
                    <td>
                        <?php if ((int)$user_row['id'] !== (int)$_SESSION['user_id']): ?>
                        <form class="inline" method="post" onsubmit="return confirm('حذف هذا المستخدم؟')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int)$user_row['id'] ?>">
                            <button class="btn btn-danger" type="submit">حذف</button>
                        </form>
                        <?php else: ?>-<?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
