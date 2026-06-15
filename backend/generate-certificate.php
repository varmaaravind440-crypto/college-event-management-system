
<?php
session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: ../frontend/student-login.html");
    exit();
}

$event = $_GET['event'];
$student_name = $_SESSION['student_name'];

header("Content-Type: application/octet-stream");
header("Content-Disposition: attachment; filename=certificate.txt");

echo "------------------------------------\n";
echo "        CERTIFICATE OF PARTICIPATION\n";
echo "------------------------------------\n\n";
echo "This is to certify that\n\n";
echo $student_name . "\n\n";
echo "has successfully participated in\n\n";
echo $event . "\n\n";
echo "------------------------------------\n";
echo "College Event Management System\n";
?>

