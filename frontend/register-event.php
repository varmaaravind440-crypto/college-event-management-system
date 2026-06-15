<?php
session_start();

$conn = new mysqli("localhost","root","","college_event_new");

$student_id = $_SESSION['student_id'];
$event_id = $_GET['event_id'];

/* STEP 1: SAVE REGISTRATION */
$conn->query("
    INSERT INTO registrations (student_id, event_id)
    VALUES ($student_id, $event_id)
");

/* STEP 2: AUTO MARK ATTENDANCE */
$check = $conn->query("
    SELECT * FROM attendance 
    WHERE student_id=$student_id AND event_id=$event_id
");

if ($check->num_rows == 0) {
    $conn->query("
        INSERT INTO attendance (student_id, event_id, status)
        VALUES ($student_id, $event_id, 'Present')
    ");
}

echo "<script>
alert('Registered & Marked Present Automatically!');
window.location.href='../frontend/events.php';
</script>";
?>