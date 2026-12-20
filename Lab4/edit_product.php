<?php
require 'config.php';
require_admin();

$product_id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$query = $db->prepare('SELECT * FROM products WHERE id = ?');
$query->execute([$product_id]);
$item = $query->fetch();
if (!$item) { header('Location: products.php'); exit; }

$error_msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $item_name   = trim($_POST['name'] ?? '');
    $item_price  = $_POST['price'] ?? '';
    $discount_coupon = $_POST['coupon'] ?? '';

    try {
        if ($item_name === '' || !is_numeric($item_price) || !is_numeric($discount_coupon)) {
            throw new Exception('يرجى تعبئة الاسم والسعر والكوبون بقيم صحيحة');
        }
        if ($item_price < 0 || $discount_coupon < 0) throw new Exception('القيم يجب أن تكون موجبة');
        if ($discount_coupon > $item_price) throw new Exception('كوبون الخصم لا يمكن أن يكون أكبر من السعر');

        $net_amount = $item_price - $discount_coupon;
        $uploaded_image = handle_image_upload('image');

        if ($uploaded_image) {
            $update_query = $db->prepare('UPDATE products SET name=?, price=?, coupon=?, remaining=?, image=? WHERE id=?');
            $update_query->execute([$item_name, $item_price, $discount_coupon, $net_amount, $uploaded_image, $product_id]);
            delete_image_file($item['image']);
        } else {
            $update_query = $db->prepare('UPDATE products SET name=?, price=?, coupon=?, remaining=? WHERE id=?');
            $update_query->execute([$item_name, $item_price, $discount_coupon, $net_amount, $product_id]);
        }

        // بعد الضغط على تحديث يتم تحديث البيانات في واجهة المنتجات
        header('Location: products.php?msg=updated');
        exit;
    } catch (Exception $ex) {
        $error_msg = $ex->getMessage();
        $item['name'] = $item_name; $item['price'] = $item_price; $item['coupon'] = $discount_coupon;
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تعديل المنتج</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container" style="max-width:520px">
    <div class="card">
        <h2>تعديل المنتج</h2>
        <?php if ($error_msg): ?><div class="msg err"><?= e($error_msg) ?></div><?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= $product_id ?>">

            <label>اسم المنتج</label>
            <input type="text" name="name" value="<?= e($item['name']) ?>" required>

            <label>سعر المنتج</label>
            <input type="number" step="0.01" min="0" name="price" id="price" value="<?= e($item['price']) ?>" required>

            <label>كوبون الخصم</label>
            <input type="number" step="0.01" min="0" name="coupon" id="coupon" value="<?= e($item['coupon']) ?>" required>

            <label>المبلغ المتبقي</label>
            <input type="text" id="remaining" readonly>

            <label>صورة المنتج</label>
            <?php if ($item['image']): ?>
                <img src="uploads/<?= e($item['image']) ?>" alt="" style="width:90px;border-radius:6px;display:block;margin-bottom:8px">
            <?php endif; ?>
            <input type="file" name="image" accept="image/*">
            <small>اتركه فارغاً للإبقاء على الصورة الحالية</small><br>

            <button class="btn" type="submit">تحديث</button>
            <a class="btn btn-gray" href="products.php">رجوع</a>
        </form>
    </div>
</div>
<script>
const p = document.getElementById('price'), c = document.getElementById('coupon'), r = document.getElementById('remaining');
function calc() { r.value = Math.max(0, (parseFloat(p.value) || 0) - (parseFloat(c.value) || 0)).toFixed(2); }
p.addEventListener('input', calc); c.addEventListener('input', calc); calc();
</script>
</body>
</html>
