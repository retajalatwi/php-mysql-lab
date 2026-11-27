<?php
// إعدادات الاتصال بقاعدة البيانات
$host = "localhost";
$user = "PHPClass";
$pass = "hello";
$db   = "MIS352";

$con = mysqli_connect($host, $user, $pass, $db);

if (!$con) {
    die("فشل الاتصال بقاعدة البيانات: " . mysqli_connect_error());
}

$message = "";

// عملية الإضافة (INSERT)
if (isset($_POST['insert_btn'])) {
    $log_id       = mysqli_real_escape_string($con, $_POST['log_id']);
    $drink_name   = mysqli_real_escape_string($con, $_POST['drink_name']);
    $caffeine_mg  = (int) $_POST['caffeine_mg'];

    if (!empty($log_id) && !empty($drink_name)) {
        $sql_insert = "INSERT INTO CaffeineLog (LOG_ID, DRINK_NAME, CAFFEINE_MG) 
                       VALUES ('$log_id', '$drink_name', $caffeine_mg)";
        if (mysqli_query($con, $sql_insert)) {
            $message = "تمت إضافة السجل بنجاح.";
        } else {
            $message = "خطأ أثناء الإضافة: " . mysqli_error($con);
        }
    } else {
        $message = "يرجى تعبئة LOG ID و DRINK NAME.";
    }
}

// عملية الحذف (DELETE)
if (isset($_POST['delete_btn'])) {
    $del_id = mysqli_real_escape_string($con, $_POST['del_id']);

    if (!empty($del_id)) {
        $sql_delete = "DELETE FROM CaffeineLog WHERE LOG_ID = '$del_id'";
        if (mysqli_query($con, $sql_delete)) {
            $message = "تم تنفيذ أمر الحذف للسجل رقم: " . htmlspecialchars($del_id);
        } else {
            $message = "خطأ أثناء الحذف: " . mysqli_error($con);
        }
    } else {
        $message = "يرجى إدخال LOG ID المراد حذفه.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Caffeine & Late-Night Log</title>
</head>
<body>
    <h2>Caffeine & Late-Night Log</h2>

    <?php if (!empty($message)): ?>
        <p><strong><?php echo htmlspecialchars($message); ?></strong></p>
    <?php endif; ?>

    <!-- نموذج إضافة سجل جديد -->
    <h3>Add New Log</h3>
    <form method="post" action="">
        <label>LOG ID:
            <input type="text" name="log_id" required>
        </label>
        <br><br>
        <label>DRINK NAME:
            <input type="text" name="drink_name" required>
        </label>
        <br><br>
        <label>CAFFEINE (MG):
            <input type="number" name="caffeine_mg" required>
        </label>
        <br><br>
        <input type="submit" name="insert_btn" value="INSERT">
    </form>

    <hr>

    <!-- نموذج حذف سجل حسب LOG ID -->
    <h3>Delete Log</h3>
    <form method="post" action="">
        <label>LOG ID to Delete:
            <input type="text" name="del_id" required>
        </label>
        <input type="submit" name="delete_btn" value="DELETE">
    </form>

    <hr>

    <!-- عرض السجلات مرتبة حسب CAFFEINE_MG تنازلياً -->
    <h3>Logs Ordered by CAFFEINE_MG</h3>
    <?php
    $result = mysqli_query($con, "SELECT * FROM CaffeineLog ORDER BY CAFFEINE_MG DESC");

    if ($result) {
        echo "<table border='1' cellpadding='6' cellspacing='0'>";
        echo "<tr><th>LOG_ID</th><th>DRINK_NAME</th><th>CAFFEINE_MG</th></tr>";

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['LOG_ID']) . "</td>";
            echo "<td>" . htmlspecialchars($row['DRINK_NAME']) . "</td>";
            echo "<td>" . htmlspecialchars($row['CAFFEINE_MG']) . "</td>";
            echo "</tr>";
        }

        echo "</table>";
        mysqli_free_result($result);
    } else {
        echo "<p>تعذر جلب البيانات (تأكدي من إنشاء جدول CaffeineLog): " . mysqli_error($con) . "</p>";
    }

    mysqli_close($con);
    ?>
</body>
</html>