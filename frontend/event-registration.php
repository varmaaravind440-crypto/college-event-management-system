<?php
session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: student-login.html");
    exit();
}

$conn = new mysqli("localhost", "root", "", "college_event_new");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* CHECK EVENT ID */
if (!isset($_GET['event_id'])) {
    die("Invalid Event");
}

$event_id = (int)$_GET['event_id'];

/* GET EVENT */
$event_result = $conn->query("
    SELECT * FROM events
    WHERE id = $event_id
");

if ($event_result->num_rows == 0) {
    die("Event Not Found");
}

$event = $event_result->fetch_assoc();

/* GET STUDENT */
$student_id = $_SESSION['student_id'];

$student_result = $conn->query("
    SELECT * FROM students
    WHERE id = $student_id
");

$student = $student_result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>

<title>Event Registration</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">

<style>

body{
    background:linear-gradient(135deg,#eef2ff,#f8fafc);
    font-family:'Segoe UI',sans-serif;
}

.form-container{
    max-width:900px;
    margin:40px auto;
}

.header-card{
    background:linear-gradient(135deg,#2563eb,#7c3aed);
    color:white;
    padding:35px;
    border-radius:20px;
    text-align:center;
    margin-bottom:25px;
    box-shadow:0 10px 25px rgba(0,0,0,.15);
}

.form-card{
    background:white;
    border-radius:20px;
    padding:30px;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
}

.event-box{
    background:#eef2ff;
    border-left:5px solid #2563eb;
    padding:20px;
    border-radius:15px;
    margin-bottom:25px;
}

.form-control{
    border-radius:12px;
    padding:12px;
}

.form-label{
    font-weight:600;
}

.submit-btn{
    background:linear-gradient(135deg,#10b981,#059669);
    border:none;
    color:white;
    padding:14px;
    width:100%;
    border-radius:12px;
    font-size:17px;
    font-weight:600;
}

.submit-btn:hover{
    opacity:.95;
}

.back-btn{
    margin-top:10px;
    width:100%;
    border-radius:12px;
}

</style>

</head>

<body>

<div class="container form-container">

<div class="header-card">
    <h2>
        <i class="bi bi-calendar-event-fill"></i>
        Event Registration
    </h2>
    <p class="mb-0">
        Complete your registration details
    </p>
</div>

<div class="form-card">

<div class="event-box">

<h4>
<?php echo htmlspecialchars($event['event_name']); ?>
</h4>

<p class="mb-1">
📅 <strong>Date:</strong>
<?php echo $event['event_date']; ?>
</p>

<p class="mb-0">
📍 <strong>Venue:</strong>
<?php echo htmlspecialchars($event['event_location']); ?>
</p>

</div>

<form action="../backend/save-registration.php" method="POST">

<input
type="hidden"
name="event_id"
value="<?php echo $event_id; ?>"
>

<div class="row">

<div class="col-md-6 mb-3">
<label class="form-label">Student Name</label>

<input
type="text"
name="student_name"
class="form-control"
value="<?php echo htmlspecialchars($student['name'] ?? ''); ?>"
required>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Email</label>

<input
type="email"
name="email"
class="form-control"
value="<?php echo htmlspecialchars($student['email'] ?? ''); ?>"
required>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Roll Number</label>

<input
type="text"
name="roll_no"
class="form-control"
placeholder="Enter Roll Number"
required>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Department</label>

<input
type="text"
name="department"
class="form-control"
value="<?php echo htmlspecialchars($student['department'] ?? ''); ?>">
</div>

<div class="col-md-12 mb-3">
<label class="form-label">Phone Number</label>

<input
type="text"
name="phone"
class="form-control"
value="<?php echo htmlspecialchars($student['phone'] ?? ''); ?>">
</div>

</div>

<button type="submit" class="submit-btn">
<i class="bi bi-check-circle-fill"></i>
 Register Event
</button>

<a href="events.php" class="btn btn-secondary back-btn">
<i class="bi bi-arrow-left"></i>
 Back To Events
</a>

</form>

</div>

</div>

</body>
</html>