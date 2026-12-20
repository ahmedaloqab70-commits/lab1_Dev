<?php
require 'config.php';
require_login();

$products_list = $db->query('SELECT * FROM products ORDER BY id DESC')->fetchAll();
$status_messages = [
    'added'   => 'تمت إضافة المنتج بنجاح',
    'updated' => 'تم تحديث المنتج بنجاح',
    'deleted' => 'تم حذف المنتج',
];
$notice = $status_messages[$_GET['msg'] ?? ''] ?? '';
$is_admin_user = is_admin();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>المنتجات</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="card">
        <div class="topbar">
            <h2 style="margin:0">واجهة المنتجات</h2>
            <div>
                <?php if ($is_admin_user): ?>
                    <a class="btn btn-gray" style="margin-top:0" href="dashboard.php">لوحة التحكم</a>
                <?php endif; ?>
                <a class="btn btn-danger" href="logout.php">تسجيل خروج</a>
            </div>
        </div>

        <?php if ($notice): ?><div class="msg ok"><?= e($notice) ?></div><?php endif; ?>

        <table>
            <thead>
            <tr>
                <th>صورة المنتج</th>
                <th>اسم المنتج</th>
                <th>سعر المنتج</th>
                <th>كوبون الخصم</th>
                <th>المبلغ المتبقي</th>
                <?php if ($is_admin_user): ?><th>الإجراءات</th><?php endif; ?>
            </tr>
            </thead>
            <tbody>
            <?php if (!$products_list): ?>
                <tr><td colspan="<?= $is_admin_user ? 6 : 5 ?>">لا توجد منتجات</td></tr>
            <?php endif; ?>
            <?php foreach ($products_list as $item): ?>
                <tr>
                    <td>
                        <?php if ($item['image']): ?>
                            <img src="uploads/<?= e($item['image']) ?>" alt="<?= e($item['name']) ?>">
                        <?php else: ?>-<?php endif; ?>
                    </td>
                    <td><?= e($item['name']) ?></td>
                    <td><?= e(rtrim(rtrim($item['price'], '0'), '.')) ?></td>
                    <td><?= e(rtrim(rtrim($item['coupon'], '0'), '.')) ?></td>
                    <td><?= e(rtrim(rtrim($item['remaining'], '0'), '.') ?: '0') ?></td>
                    <?php if ($is_admin_user): ?>
                    <td>
                        <a class="btn btn-edit" href="edit_product.php?id=<?= (int)$item['id'] ?>">تعديل</a>
                        <form class="inline" method="post" action="delete_product.php"
                              onsubmit="return confirm('هل تريد حذف هذا المنتج؟')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                            <button class="btn btn-danger" type="submit">حذف</button>
                        </form>
                    </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
