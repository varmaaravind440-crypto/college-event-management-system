<?php
session_start();

$conn = new mysqli("localhost", "root", "", "college_event_new");

if (!isset($_SESSION['admin'])) {
    header("Location: ../frontend/admin-login.html");
    exit();
}

$student_id = $_GET['student_id'];
$event = $_GET['event'];
$status = $_GET['status'];

$sql = "INSERT INTO attendance (student_id, event_name, status)
        VALUES ($student_id, '$event', '$status')";

if ($conn->query($sql) === TRUE) {
    echo "Attendance Marked Successfully";
    echo "<br><a href='../frontend/attendance.php'>Go Back</a>";
} else {
    echo "Error: " . $conn->error;
}
?>