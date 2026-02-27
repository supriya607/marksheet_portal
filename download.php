<?php
session_start();
include 'db_connect.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$uid = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Fetch the marks
$query = "SELECT * FROM marks WHERE student_id='$uid'";
$result = mysqli_query($conn, $query);
$m = mysqli_fetch_assoc($result);

if ($m) {
    // Calculations
    $total = $m['soft_eng'] + $m['data_struct'] + $m['op_system'] + $m['java_prog'];
    $perc = $total / 4;
    $cgpa = $perc / 10;
    $status = ($perc >= 40) ? "PASS" : "FAIL";

    // Set the filename
    $filename = "marksheet_" . str_replace(' ', '_', $username) . ".txt";

    // Tell the browser to download the file
    header("Content-Type: text/plain");
    header("Content-Disposition: attachment; filename=$filename");

    // The content of the file
    echo "ABC UNIVERSITY - OFFICIAL MARKSHEET\r\n";
    echo "------------------------------------\r\n";
    echo "Student Name : " . $username . "\r\n";
    echo "------------------------------------\r\n";
    echo "Software Engineering : " . $m['soft_eng'] . "\r\n";
    echo "Data Structure       : " . $m['data_struct'] . "\r\n";
    echo "Operating System     : " . $m['op_system'] . "\r\n";
    echo "Java Programming     : " . $m['java_prog'] . "\r\n";
    echo "------------------------------------\r\n";
    echo "Total Percentage     : " . $perc . "%\r\n";
    echo "Calculated CGPA      : " . number_format($cgpa, 2) . "\r\n";
    echo "Final Result         : " . $status . "\r\n";
    echo "------------------------------------\r\n";
    echo "Generated on: " . date("Y-m-d H:i:s");
} else {
    echo "No marks record found to download.";
}
?>