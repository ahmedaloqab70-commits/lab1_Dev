<?php
require 'config.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $product_id = (int)($_POST['id'] ?? 0);

    $query = $db->prepare('SELECT image FROM products WHERE id = ?');
    $query->execute([$product_id]);
    if ($item = $query->fetch()) {
        $db->prepare('DELETE FROM products WHERE id = ?')->execute([$product_id]);
        delete_image_file($item['image']);
    }
}
header('Location: products.php?msg=deleted');
exit;
