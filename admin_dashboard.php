<?php
session_start();
include 'db_connect.php';

if ($_SESSION['role'] != 'admin') { header("Location: index.php"); }

if (isset($_POST['submit'])) {
    $sid = $_POST['sid'];
    $se = $_POST['se'];
    $ds = $_POST['ds'];
    $os = $_POST['os'];
    $jp = $_POST['jp'];

    $check = mysqli_query($conn, "SELECT * FROM marks WHERE student_id='$sid'");
    if (mysqli_num_rows($check) > 0) {
        mysqli_query($conn, "UPDATE marks SET soft_eng='$se', data_struct='$ds', op_system='$os', java_prog='$jp' WHERE student_id='$sid'");
    } else {
        mysqli_query($conn, "INSERT INTO marks (student_id, soft_eng, data_struct, op_system, java_prog) VALUES ('$sid', '$se', '$ds', '$os', '$jp')");
    }
    echo "<script>alert('Marks Saved Successfully');</script>";
}

$students = mysqli_query($conn, "SELECT * FROM users WHERE role='student'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Admin Panel - Enter Marks</h2>
    <div class="form-container">
        <form method="post">
            <label>Select Student:</label>
            <select name="sid">
                <?php while($s = mysqli_fetch_assoc($students)) {
                    echo "<option value='".$s['id']."'>".$s['username']."</option>";
                } ?>
            </select><br>
            <input type="number" name="se" placeholder="Software Engineering" required><br>
            <input type="number" name="ds" placeholder="Data Structure" required><br>
            <input type="number" name="os" placeholder="Operating System" required><br>
            <input type="number" name="jp" placeholder="Java Programming" required><br>
            <button type="submit" name="submit">Save Marks</button>
        </form>
        <br><a href="index.php">Logout</a>
    </div>
</body>
</html>