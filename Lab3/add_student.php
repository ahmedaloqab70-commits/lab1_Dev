
<?php
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $std_name = trim($_POST["std_name"]);

    if ($std_name == "") {
        $message = "يرجى إدخال اسم الطالب";
    }
    elseif (!isset($_FILES["student_image"]) ||
            $_FILES["student_image"]["error"] != UPLOAD_ERR_OK) {
        $message = "حدث خطأ أثناء رفع الصورة";
    }
    else {

        $image = $_FILES["student_image"];

        if ($image["size"] > 5 * 1024 * 1024) {
            $message = "حجم الصورة يجب ألا يتجاوز 2 ميجابايت";
        }
        else {

            $imageInfo = getimagesize($image["tmp_name"]);

            if ($imageInfo === false) {
                $message = "الملف المحدد ليس صورة صحيحة";
            }
            else {

                $allowedTypes = [
                    "image/jpeg" => "jpg",
                    "image/png" => "png",
                    "image/webp" => "webp"
                ];

                $mime = $imageInfo["mime"];

                if (!isset($allowedTypes[$mime])) {
                    $message = "نوع الصورة غير مسموح";
                }
                else {

                    $extension = $allowedTypes[$mime];

                    $newName = bin2hex(random_bytes(16))
                             . "." . $extension;

                    $imagePath = "uploads/" . $newName;

                    $destination = __DIR__ . "/" . $imagePath;

                    if (move_uploaded_file(
                        $image["tmp_name"],
                        $destination
                    )) {

                        $stmt = $conn->prepare(
                            "INSERT INTO student (std_name, image)
                             VALUES (?, ?)"
                        );

                        $stmt->bind_param(
                            "ss",
                            $std_name,
                            $imagePath
                        );

                        if ($stmt->execute()) {
                            header("Location: students.php");
                            exit;
                        }
                        else {
                            unlink($destination);
                            $message = "تعذر حفظ بيانات الطالب";
                        }

                        $stmt->close();
                    }
                    else {
                        $message = "تعذر نقل الصورة إلى مجلد uploads";
                    }
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>إضافة طالب</title>

    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
            padding: 30px;
        }

        .container {
            background: white;
            width: 400px;
            margin: auto;
            padding: 25px;
            border-radius: 10px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #1677cc;
            color: white;
            border: none;
            cursor: pointer;
        }

        .message {
            color: red;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>إضافة طالب جديد</h2>

    <p class="message">
        <?= htmlspecialchars($message) ?>
    </p>

    <form method="POST" enctype="multipart/form-data">

        <label>اسم الطالب:</label>
        <input type="text" name="std_name" required>

        <label>صورة الطالب:</label>
        <input type="file"
               name="student_image"
               accept="image/jpeg,image/png,image/webp"
               required>

        <button type="submit">إضافة الطالب</button>

    </form>

    <br>

    <a href="students.php">عرض الطلاب</a>

</div>

</body>
</html>
<!-- http://localhost/student_project/add_student.php -->
