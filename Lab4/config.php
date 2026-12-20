<?php
const DB_HOST = '127.0.0.1';   // بدل localhost لتجنب مشاكل socket
const DB_PORT = '3306';        // غيّره إذا كان MySQL عندك على 3307 مثلاً
const DB_NAME = 'shop_db';
const DB_USER = 'root';
const DB_PASS = '';

session_start();

try {
    $db = new PDO(
        "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $ex) {
    // للتشخيص فقط: احذف السطر التالي بعد حل المشكلة
    die('تعذر الاتصال بقاعدة البيانات: ' . htmlspecialchars($ex->getMessage()));
}
function e($text) { return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8'); }

function is_logged_in() { return isset($_SESSION['user_id']); }
function is_admin() { return is_logged_in() && $_SESSION['role'] === 'admin'; }

function require_login() {
    if (!is_logged_in()) { header('Location: login.php'); exit; }
}
function require_admin() {
    require_login();
    if (!is_admin()) { header('Location: products.php'); exit; }
}

function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field() {
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}
function csrf_check() {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(403);
        die('طلب غير صالح');
    }
}

// رفع صورة المنتج: يرجع اسم الملف أو null أو يرمي استثناء عند الخطأ
function handle_image_upload($input_name = 'image') {
    if (empty($_FILES[$input_name]['name'])) return null;
    if ($_FILES[$input_name]['error'] !== UPLOAD_ERR_OK) throw new Exception('فشل رفع الصورة');
    if ($_FILES[$input_name]['size'] > 2 * 1024 * 1024) throw new Exception('حجم الصورة يجب ألا يتجاوز 2MB');

    $mime_type = (new finfo(FILEINFO_MIME_TYPE))->file($_FILES[$input_name]['tmp_name']);
    $allowed_types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
    if (!isset($allowed_types[$mime_type])) throw new Exception('نوع الصورة غير مدعوم (jpg, png, gif, webp)');

    $file_name = bin2hex(random_bytes(8)) . '.' . $allowed_types[$mime_type];
    if (!move_uploaded_file($_FILES[$input_name]['tmp_name'], __DIR__ . '/uploads/' . $file_name)) {
        throw new Exception('تعذر حفظ الصورة');
    }
    return $file_name;
}

function delete_image_file($file_name) {
    if ($file_name && preg_match('/^[a-f0-9]+\.(jpg|png|gif|webp)$/', $file_name)) {
        @unlink(__DIR__ . '/uploads/' . $file_name);
    }
}
