<?php
session_start();

if (!isset($_SESSION['organizer_id'])) {
    header("Location: organizer-login.html");
    exit();
}

$conn = new mysqli("localhost", "root", "", "college_event_new");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$totalParticipants = $conn->query("SELECT COUNT(*) total FROM registrations")->fetch_assoc()['total'];

$approvedParticipants = $conn->query("SELECT COUNT(*) total FROM registrations WHERE status='Approved'")->fetch_assoc()['total'];

/*
   Replace these with real queries later
   when you create an events table
*/
$today = date("Y-m-d");

/* TOTAL EVENTS */
$res = $conn->query("SELECT COUNT(*) AS total FROM events");
$totalEvents = $res ? $res->fetch_assoc()['total'] : 0;

/* UPCOMING EVENTS */
$res = $conn->query("SELECT COUNT(*) AS total FROM events WHERE event_date >= '$today'");
$upcomingEvents = $res ? $res->fetch_assoc()['total'] : 0;

/* COMPLETED EVENTS */
$res = $conn->query("SELECT COUNT(*) AS total FROM events WHERE event_date < '$today'");
$completedEvents = $res ? $res->fetch_assoc()['total'] : 0;

$recentRegistrations = $conn->query("
SELECT *
FROM registrations
ORDER BY id DESC
LIMIT 5
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Organizer Dashboard</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">

<style>

body{
    background:#f4f7fc;
    font-family:'Segoe UI',sans-serif;
}

.header{
    background:linear-gradient(135deg,#2563eb,#7c3aed);
    color:white;
    padding:35px;
    border-radius:20px;
    margin-bottom:25px;
    box-shadow:0 8px 20px rgba(0,0,0,.15);
}

.dashboard-card{
    border:none;
    border-radius:20px;
    color:white;
    padding:25px;
    transition:.3s;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
}

.dashboard-card:hover{
    transform:translateY(-5px);
}

.card1{
    background:linear-gradient(135deg,#2563eb,#1d4ed8);
}

.card2{
    background:linear-gradient(135deg,#f59e0b,#d97706);
}

.card3{
    background:linear-gradient(135deg,#10b981,#059669);
}

.card4{
    background:linear-gradient(135deg,#8b5cf6,#7c3aed);
}

.icon{
    font-size:42px;
}

.quick-btn{
    display:block;
    text-decoration:none;
    padding:18px;
    border-radius:15px;
    color:white;
    font-weight:600;
    margin-bottom:15px;
    transition:.3s;
}

.quick-btn:hover{
    color:white;
    transform:translateY(-3px);
}

.btn-create{
    background:#2563eb;
}

.btn-manage{
    background:#10b981;
}

.btn-attendance{
    background:#f59e0b;
}

.btn-report{
    background:#8b5cf6;
}

.section{
    background:white;
    border-radius:20px;
    padding:25px;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
}

.table thead{
    background:#2563eb;
    color:white;
}

</style>

</head>

<body>

<div class="container py-4">

<div class="header">
    <h1>🎯 Organizer Dashboard</h1>
    <p class="mb-0">
        Welcome <?php echo $_SESSION['organizer_name']; ?>
    </p>
</div>

<div class="row g-4">

    <div class="col-md-3">
        <div class="dashboard-card card1">
            <i class="bi bi-calendar-event-fill icon"></i>
            <h2><?php echo $totalEvents; ?></h2>
            <p>Total Events</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="dashboard-card card2">
            <i class="bi bi-clock-history icon"></i>
            <h2><?php echo $upcomingEvents; ?></h2>
            <p>Upcoming Events</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="dashboard-card card3">
            <i class="bi bi-check-circle-fill icon"></i>
            <h2><?php echo $completedEvents; ?></h2>
            <p>Completed Events</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="dashboard-card card4">
            <i class="bi bi-people-fill icon"></i>
            <h2><?php echo $totalParticipants; ?></h2>
            <p>Total Participants</p>
        </div>
    </div>

</div>

<div class="row mt-5">

    <div class="col-lg-4">

        <div class="section">

            <h4 class="mb-4">⚡ Quick Actions</h4>

            <a href="create-event.php" class="quick-btn btn-create">
                ➕ Create Event
            </a>

            <a href="manage-events.php" class="quick-btn btn-manage">
                📋 Manage Events
            </a>

            <a href="attendance.php" class="quick-btn btn-attendance">
                ✅ Attendance
            </a>

            <a href="reports.php" class="quick-btn btn-report">
                📊 Reports
            </a>

        </div>

    </div>

    <div class="col-lg-8">

        <div class="section">

            <h4 class="mb-4">👥 Recent Registrations</h4>

            <table class="table table-hover">

                <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Event</th>
                    <th>Status</th>
                </tr>
                </thead>

                <tbody>

                <?php
                if($recentRegistrations && $recentRegistrations->num_rows > 0){

                    while($row = $recentRegistrations->fetch_assoc()){
                ?>

                <tr>
                    <td><?php echo $row['student_id']; ?></td>
                    <td><?php echo $row['event_name']; ?></td>
                    <td><?php echo $row['status']; ?></td>
                </tr>

                <?php
                    }
                } else {
                    echo "<tr><td colspan='3'>No registrations found</td></tr>";
                }
                ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<div class="mt-4">
    <a href="../backend/logout.php" class="btn btn-danger btn-lg">
        <i class="bi bi-box-arrow-right"></i>
        Logout
    </a>
</div>

</div>

</body>
</html>