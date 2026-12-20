
<?php

include "db.php";

$sql = "SELECT * FROM student ORDER BY std_id DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>قائمة الطلاب</title>

    <style>

        body {
            font-family: Arial;
            background: #f2f2f2;
            padding: 25px;
        }

        h1 {
            text-align: center;
        }

        .students {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            max-width: 1000px;
            margin: 30px auto;
        }

        .card {
            background: white;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 8px #ccc;
        }

        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
        }

        .card h3 {
            margin-bottom: 5px;
        }

        .add {
            display: block;
            text-align: center;
            margin: 20px;
        }

        @media (max-width: 700px) {
            .students {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 450px) {
            .students {
                grid-template-columns: 1fr;
            }
        }

    </style>
</head>

<body>

<h1>قائمة الطلاب</h1>

<a class="add" href="add_student.php">
    إضافة طالب جديد
</a>

<div class="students">

    <?php if ($result && $result->num_rows > 0): ?>

        <?php while ($row = $result->fetch_assoc()): ?>

            <div class="card">

                <img
                    src="<?= htmlspecialchars($row['image']) ?>"
                    alt="صورة الطالب"
                >

                <h3>
                    <?= htmlspecialchars($row['std_name']) ?>
                </h3>

                <p>
                    رقم الطالب:
                    <?= htmlspecialchars($row['std_id']) ?>
                </p>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <p>لا يوجد طلاب مسجلون حتى الآن.</p>

    <?php endif; ?>

</div>

</body>
</html>

<?php
$conn->close();
?>
