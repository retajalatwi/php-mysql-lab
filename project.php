<?php
$host = "localhost";
$user = "PHPClass";
$pass = "hello";
$db   = "MIS352";

$con = mysqli_connect($host, $user, $pass, $db);
if (mysqli_connect_errno()) {
    die("Failed to connect to MySQL: " . mysqli_connect_error());
}

$createTableSql = "CREATE TABLE IF NOT EXISTS CaffeineLog (
    LOG_ID VARCHAR(50) PRIMARY KEY,
    DRINK_NAME VARCHAR(100) NOT NULL,
    CAFFEING_MG INT NOT NULL
)";
if (!mysqli_query($con, $createTableSql)) {
    die("Error creating table: " . mysqli_error($con));
}

$message = "";
$isError = false;

if (isset($_POST['insert_btn'])) {
    $log_id     = mysqli_real_escape_string($con, trim($_POST['log_id']));
    $drink_name = mysqli_real_escape_string($con, trim($_POST['drink_name']));
    $caffeine   = intval($_POST['caffeine_mg']);

    if ($log_id !== "" && $drink_name !== "") {
        $sql = "INSERT INTO CaffeineLog (LOG_ID, DRINK_NAME, CAFFEING_MG) VALUES ('$log_id', '$drink_name', $caffeine)";
        if (mysqli_query($con, $sql)) {
            $message = "Coffee entry added.";
        } else {
            $message = "Could not add entry: " . mysqli_error($con);
            $isError = true;
        }
    }
}

if (isset($_POST['update_btn'])) {
    $log_id     = mysqli_real_escape_string($con, trim($_POST['upd_id']));
    $drink_name = mysqli_real_escape_string($con, trim($_POST['upd_drink']));
    $caffeine   = intval($_POST['upd_caffeine']);

    if ($log_id !== "" && $drink_name !== "") {
        $sql = "UPDATE CaffeineLog SET DRINK_NAME='$drink_name', CAFFEING_MG=$caffeine WHERE LOG_ID='$log_id'";
        if (mysqli_query($con, $sql)) {
            if (mysqli_affected_rows($con) > 0) {
                $message = "Coffee entry updated.";
            } else {
                $message = "No entry found with that ID.";
                $isError = true;
            }
        } else {
            $message = "Could not update entry: " . mysqli_error($con);
            $isError = true;
        }
    }
}

if (isset($_POST['delete_btn'])) {
    $del_id = mysqli_real_escape_string($con, trim($_POST['del_id']));
    if ($del_id !== "") {
        $sql = "DELETE FROM CaffeineLog WHERE LOG_ID='$del_id'";
        if (mysqli_query($con, $sql)) {
            if (mysqli_affected_rows($con) > 0) {
                $message = "Coffee entry deleted.";
            } else {
                $message = "No entry found with that ID.";
                $isError = true;
            }
        } else {
            $message = "Could not delete entry: " . mysqli_error($con);
            $isError = true;
        }
    }
}

$search_name = isset($_GET['search_drink']) ? mysqli_real_escape_string($con, trim($_GET['search_drink'])) : "";
$sort_col    = isset($_GET['sort_by']) ? $_GET['sort_by'] : "CAFFEING_MG";
$sort_dir    = (isset($_GET['sort_dir']) && strtoupper($_GET['sort_dir']) === "DESC") ? "DESC" : "ASC";

$allowed_cols = [
    "LOG_ID"      => "LOG_ID",
    "DRINK_NAME"  => "DRINK_NAME",
    "CAFFEING_MG" => "CAFFEING_MG"
];
$order_column = isset($allowed_cols[$sort_col]) ? $allowed_cols[$sort_col] : "CAFFEING_MG";

$selectSql = "SELECT * FROM CaffeineLog";
if ($search_name !== "") {
    $selectSql .= " WHERE DRINK_NAME LIKE '%$search_name%'";
}
$selectSql .= " ORDER BY $order_column $sort_dir";

$result = mysqli_query($con, $selectSql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Coffee Log</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f0;
            color: #252b1e;
            margin: 25px;
        }
        .wrap {
            max-width: 980px;
            margin: 0 auto;
        }
        .top-bar {
            background-color: #e6ecdc;
            border: 1px solid #c5d1b5;
            padding: 16px 20px;
            margin-bottom: 18px;
        }
        .top-bar h1 {
            margin: 0 0 4px;
            font-size: 22px;
            color: #3d4a26;
        }
        .top-bar p {
            margin: 0;
            font-size: 13px;
            color: #55633c;
        }
        .notice {
            padding: 10px 14px;
            margin-bottom: 18px;
            border: 1px solid #8ca369;
            background-color: #e9f0df;
            color: #2e3b1b;
            font-size: 14px;
        }
        .notice.err {
            border-color: #c97a7a;
            background-color: #f9e8e8;
            color: #7c2626;
        }
        .row-3 {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }
        .panel {
            background-color: #ffffff;
            border: 1px solid #c5d1b5;
            padding: 14px 16px;
            flex: 1 1 280px;
        }
        .panel h2 {
            margin: 0 0 12px;
            font-size: 16px;
            color: #4b5b2e;
            padding-bottom: 6px;
            border-bottom: 1px solid #e2e8d8;
        }
        .field {
            margin-bottom: 10px;
        }
        .field label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 4px;
            color: #3a4625;
        }
        .field input, .field select {
            width: 100%;
            box-sizing: border-box;
            padding: 6px 8px;
            border: 1px solid #b8c5a6;
            background-color: #fafbf8;
            color: #252b1e;
            font-size: 13px;
        }
        .btn {
            background-color: #556635;
            color: #ffffff;
            border: 1px solid #445229;
            padding: 7px 14px;
            font-size: 13px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn:hover {
            background-color: #445229;
        }
        .btn-reset {
            background-color: #e6ecdc;
            color: #3a4625;
            border: 1px solid #b8c5a6;
            padding: 7px 12px;
            font-size: 13px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .filter-row {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: flex-end;
            margin-bottom: 14px;
        }
        .filter-row .field {
            margin-bottom: 0;
            flex: 1 1 170px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #ffffff;
            font-size: 13px;
        }
        th, td {
            border: 1px solid #c5d1b5;
            padding: 8px 10px;
            text-align: left;
        }
        th {
            background-color: #556635;
            color: #ffffff;
        }
        tr:nth-child(even) td {
            background-color: #f6f8f2;
        }
    </style>
</head>
<body>
<div class="wrap">
    <div class="top-bar">
        <h1>Coffee Log</h1>
        <p>MIS352 &mdash; CaffeineLog (Add, Update, Delete, Search &amp; Order)</p>
    </div>

    <?php if ($message !== ""): ?>
        <div class="notice <?php echo $isError ? "err" : ""; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <div class="row-3">
        <div class="panel">
            <h2>Add Coffee</h2>
            <form method="post" action="">
                <div class="field">
                    <label>LOG ID</label>
                    <input type="text" name="log_id" required>
                </div>
                <div class="field">
                    <label>DRINK NAME</label>
                    <input type="text" name="drink_name" required>
                </div>
                <div class="field">
                    <label>CAFFEING MG</label>
                    <input type="number" name="caffeine_mg" required>
                </div>
                <button type="submit" name="insert_btn" class="btn">Add</button>
            </form>
        </div>

        <div class="panel">
            <h2>Update Coffee</h2>
            <form method="post" action="">
                <div class="field">
                    <label>LOG ID</label>
                    <input type="text" name="upd_id" required>
                </div>
                <div class="field">
                    <label>NEW DRINK NAME</label>
                    <input type="text" name="upd_drink" required>
                </div>
                <div class="field">
                    <label>NEW CAFFEING MG</label>
                    <input type="number" name="upd_caffeine" required>
                </div>
                <button type="submit" name="update_btn" class="btn">Update</button>
            </form>
        </div>

        <div class="panel">
            <h2>Delete Coffee</h2>
            <form method="post" action="">
                <div class="field">
                    <label>LOG ID</label>
                    <input type="text" name="del_id" required>
                </div>
                <button type="submit" name="delete_btn" class="btn">Delete</button>
            </form>
        </div>
    </div>

    <div class="panel">
        <h2>Coffee Entries</h2>
        <form method="get" action="" class="filter-row">
            <div class="field">
                <label>Search Drink</label>
                <input type="text" name="search_drink" value="<?php echo htmlspecialchars($search_name); ?>">
            </div>
            <div class="field">
                <label>Order By</label>
                <select name="sort_by">
                    <option value="CAFFEING_MG" <?php echo ($order_column === "CAFFEING_MG") ? "selected" : ""; ?>>CAFFEING_MG</option>
                    <option value="DRINK_NAME" <?php echo ($order_column === "DRINK_NAME") ? "selected" : ""; ?>>DRINK_NAME</option>
                    <option value="LOG_ID" <?php echo ($order_column === "LOG_ID") ? "selected" : ""; ?>>LOG_ID</option>
                </select>
            </div>
            <div class="field">
                <label>Direction</label>
                <select name="sort_dir">
                    <option value="ASC" <?php echo ($sort_dir === "ASC") ? "selected" : ""; ?>>ASC</option>
                    <option value="DESC" <?php echo ($sort_dir === "DESC") ? "selected" : ""; ?>>DESC</option>
                </select>
            </div>
            <div>
                <button type="submit" class="btn">Apply</button>
                <a href="project.php" class="btn-reset">Clear</a>
            </div>
        </form>

        <table>
            <thead>
                <tr>
                    <th>LOG_ID</th>
                    <th>DRINK_NAME</th>
                    <th>CAFFEING_MG</th>
                </tr>
            </thead>
            <tbody>
            <?php
            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_array($result)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['LOG_ID']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['DRINK_NAME']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['CAFFEING_MG']) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='3'>No entries found.</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
<?php
mysqli_close($con);
?>
