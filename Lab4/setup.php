<?php
// شغّل هذا الملف مرة واحدة من المتصفح لإنشاء حساب المدير الافتراضي (admin / admin123)
// ثم احذفه بعد الانتهاء.
require 'config.php';

$hash = password_hash('admin123', PASSWORD_DEFAULT);
$stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
$stmt->execute(['admin']);

if ($row = $stmt->fetch()) {
    $pdo->prepare('UPDATE users SET password = ?, role = "admin" WHERE id = ?')->execute([$hash, $row['id']]);
} else {
    $pdo->prepare('INSERT INTO users (username, password, role) VALUES ("admin", ?, "admin")')->execute([$hash]);
}
echo 'تم إنشاء حساب المدير: admin / admin123 — احذف ملف setup.php الآن.';
