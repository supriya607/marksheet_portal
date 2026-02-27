<?php
session_start();
include 'db_connect.php';

// Redirect to login if user is not a student
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: index.php");
    exit();
}

$uid = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Fetch marks for the logged-in student
$query = "SELECT * FROM marks WHERE student_id='$uid'";
$result = mysqli_query($conn, $query);
$m = mysqli_fetch_assoc($result);

$has_marks = false;
if ($m) {
    $has_marks = true;
    $total = $m['soft_eng'] + $m['data_struct'] + $m['op_system'] + $m['java_prog'];
    $perc = $total / 4;
    
    // CGPA Calculation (Simple 10-point scale)
    $cgpa = $perc / 10;
    
    // Pass/Fail Logic
    $status = ($perc >= 40) ? "PASS" : "FAIL";
    $status_class = ($status == "PASS") ? "pass-text" : "fail-text";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Marksheet | ABC University</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="marksheet-container">
        <div class="marksheet-header">
            <h1>ABC UNIVERSITY</h1>
            <p>Official Academic Transcript</p>
        </div>

        <div class="student-info">
            <p><strong>Student Name:</strong> <?php echo $username; ?></p>
            <p><strong>Department:</strong> Computer Science & Engineering</p>
        </div>

        <?php if ($has_marks): ?>
        <table>
            <thead>
                <tr>
                    <th>Subject Name</th>
                    <th>Obtained Marks</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Software Engineering</td>
                    <td><?php echo $m['soft_eng']; ?></td>
                </tr>
                <tr>
                    <td>Data Structure</td>
                    <td><?php echo $m['data_struct']; ?></td>
                </tr>
                <tr>
                    <td>Operating System</td>
                    <td><?php echo $m['op_system']; ?></td>
                </tr>
                <tr>
                    <td>Java Programming</td>
                    <td><?php echo $m['java_prog']; ?></td>
                </tr>
                <tr class="highlight-row">
                    <td>Total Percentage</td>
                    <td><?php echo $perc; ?>%</td>
                </tr>
                <tr class="highlight-row">
                    <td>Final CGPA</td>
                    <td><?php echo number_format($cgpa, 2); ?></td>
                </tr>
                <tr class="highlight-row">
                    <td>Result Status</td>
                    <td class="<?php echo $status_class; ?>"><?php echo $status; ?></td>
                </tr>
            </tbody>
        </table>

        <div class="action-buttons">
            <button onclick="window.print()" class="btn-print">Print Marksheet</button>
            <a href="download.php" class="btn-download">Download Data</a>
        </div>

        <?php else: ?>
            <div class="no-data">
                <p>Marks have not been uploaded by the Administrator yet.</p>
            </div>
        <?php endif; ?>

        <div class="footer-links">
            <a href="index.php">Logout from System</a>
        </div>
    </div>

</body>
</html>