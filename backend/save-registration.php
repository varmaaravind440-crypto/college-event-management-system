<?php
session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: ../frontend/student-login.html");
    exit();
}

$conn = new mysqli("localhost","root","","college_event_new");

if ($conn->connect_error) {
    die("Connection failed: ".$conn->connect_error);
}

$student_id = $_SESSION['student_id'];

$event_id = $_POST['event_id'];

$student_name = $_POST['student_name'];
$email = $_POST['email'];
$roll_no = $_POST['roll_no'];
$department = $_POST['department'];
$phone = $_POST['phone'];

/* GET EVENT DETAILS */
$event_query = $conn->query("
    SELECT * FROM events
    WHERE id = $event_id
");

if($event_query->num_rows == 0){
    die("Event not found");
}

$event = $event_query->fetch_assoc();

$event_name = $event['event_name'];
$event_date = $event['event_date'];

/* CHECK DUPLICATE */
$check = $conn->query("
    SELECT *
    FROM registrations
    WHERE student_id='$student_id'
    AND event_name='$event_name'
");

if($check->num_rows > 0){

    echo "
    <script>
    alert('Already Registered');
    window.location.href='../frontend/events.php';
    </script>";
    exit();
}

/* SAVE */
$conn->query("
INSERT INTO registrations
(
student_id,
event_name,
event_date,
status
)
VALUES
(
'$student_id',
'$event_name',
'$event_date',
'Pending'
)
");

echo "
<script>
alert('Registration Successful');
window.location.href='../frontend/student-dashboard.php';
</script>";
?>