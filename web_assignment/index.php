
<?php
include "db.php";

// إضافة البيانات
if (isset($_POST['add'])) {

    $name = $_POST['name'];
    $age = $_POST['age'];
    $specialty = $_POST['specialty'];

    // رفع الصورة
    $image = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp_name, "uploads/" . $image);

    // إدخال البيانات في قاعدة البيانات
    $sql = "INSERT INTO items (name, age, specialty, image)
            VALUES ('$name', '$age', '$specialty', '$image')";

    mysqli_query($conn, $sql);

    header("Location: index.php");
    exit();
}

// جلب البيانات
$result = mysqli_query($conn, "SELECT * FROM items ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>إضافة العناصر</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>إضافة عنصر جديد</h1>

    <form method="POST" enctype="multipart/form-data">

        <input type="text" name="name"
               placeholder="الاسم" required>

        <input type="number" name="age"
               placeholder="العمر" required>

        <input type="text" name="specialty"
               placeholder="التخصص" required>

        <label for="image" class="upload-btn">
            اختاري صورة
        </label>

        <input type="file" id="image" name="image"
               accept="image/*" required hidden>

        <p id="file-name">لم يتم اختيار صورة بعد</p>

        <button type="submit" name="add">
            إضافة
        </button>

    </form>

    <h2>العناصر المضافة</h2>

    <div class="container">

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

            <div class="card">

                <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>"
                     alt="صورة العنصر">

                <h3>
                    <?php echo htmlspecialchars($row['name']); ?>
                </h3>

                <p>
                    العمر:
                    <?php echo htmlspecialchars($row['age']); ?>
                </p>

                <p>
                    التخصص:
                    <?php echo htmlspecialchars($row['specialty']); ?>
                </p>

            </div>

        <?php } ?>

    </div>

    <script>
        document.getElementById("image").addEventListener("change", function() {

            if (this.files.length > 0) {
                document.getElementById("file-name").textContent =
                    "الصورة المختارة: " + this.files[0].name;
            }

        });
    </script>

</body>
</html>
