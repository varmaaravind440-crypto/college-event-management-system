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

$student_id = $_SESSION['student_id'];
$name = $_SESSION['student_name'] ?? "Student";

$today = date("Y-m-d");

$stmt = $conn->prepare("
    SELECT *
    FROM registrations
    WHERE student_id = ?
    ORDER BY event_date DESC
");

$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

$events = [];

$registered = 0;
$upcoming = 0;
$completed = 0;
$certificates = 0;

while ($row = $result->fetch_assoc()) {

    $events[] = $row;

    $registered++;

    $status = strtolower(trim($row['status']));

    if ($status == "approved") {

        if ($row['event_date'] >= $today) {
            $upcoming++;
        }

        if ($row['event_date'] < $today) {
            $completed++;
            $certificates++;
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Student Dashboard</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:linear-gradient(135deg,#eef2ff,#f8fafc);
    font-family:'Segoe UI',sans-serif;
}

/* HEADER */

.header-box{
    background:linear-gradient(135deg,#2563eb,#7c3aed);
    color:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,.15);
}

.header-box h2{
    font-weight:700;
}

/* CARDS */

.card-box{
    border-radius:18px;
    padding:25px;
    color:white;
    text-align:center;
    transition:.3s;
    box-shadow:0 10px 25px rgba(0,0,0,.12);
}

.card-box:hover{
    transform:translateY(-8px);
}

.c1{
    background:linear-gradient(135deg,#2563eb,#1d4ed8);
}

.c2{
    background:linear-gradient(135deg,#f59e0b,#d97706);
}

.c3{
    background:linear-gradient(135deg,#10b981,#059669);
}

.c4{
    background:linear-gradient(135deg,#8b5cf6,#7c3aed);
}

.number{
    font-size:40px;
    font-weight:700;
}

/* TABLE */

.table-box{
    margin-top:30px;
    background:white;
    border-radius:20px;
    padding:25px;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
}

.table-title{
    font-size:24px;
    font-weight:700;
    margin-bottom:20px;
}

.table thead{
    background:linear-gradient(135deg,#2563eb,#7c3aed);
    color:white;
}

.table tbody tr:hover{
    background:#f8fafc;
}

.event-name{
    font-weight:600;
}

.empty-box{
    text-align:center;
    padding:40px;
    color:#64748b;
}

.badge{
    padding:8px 12px;
    font-size:13px;
    border-radius:10px;
}

</style>

</head>

<body>

<?php include("navbar.php"); ?>

<div class="container py-4">

    <!-- HEADER -->

    <div class="header-box mb-4">

        <h2>
            Welcome,
            <?php echo htmlspecialchars($name); ?>
            🎓
        </h2>

        <p class="mb-0">
            Track your events, registrations, certificates and progress
        </p>

    </div>

    <!-- DASHBOARD CARDS -->

    <div class="row g-4">

        <div class="col-md-3">
            <div class="card-box c1">
                <div class="number">
                    <?php echo $registered; ?>
                </div>
                <h5>Registered Events</h5>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-box c2">
                <div class="number">
                    <?php echo $upcoming; ?>
                </div>
                <h5>Upcoming Events</h5>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-box c3">
                <div class="number">
                    <?php echo $completed; ?>
                </div>
                <h5>Completed Events</h5>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-box c4">
                <div class="number">
                    <?php echo $certificates; ?>
                </div>
                <h5>Certificates</h5>
            </div>
        </div>

    </div>

    <!-- EVENTS TABLE -->

    <div class="table-box">

        <div class="table-title">
            📌 My Registered Events
        </div>

        <?php if(count($events) > 0){ ?>

        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>Event Name</th>
                    <th>Event Date</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach($events as $event){ ?>

                <tr>

                    <td class="event-name">
                        <?php echo htmlspecialchars($event['event_name']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($event['event_date']); ?>
                    </td>

                    <td>

                    <?php

                    $status = strtolower(trim($event['status']));

                    if($status == "approved"){
                        echo "<span class='badge bg-success'>Approved</span>";
                    }
                    elseif($status == "rejected"){
                        echo "<span class='badge bg-danger'>Rejected</span>";
                    }
                    else{
                        echo "<span class='badge bg-warning text-dark'>Pending</span>";
                    }

                    ?>

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

        <?php } else { ?>

        <div class="empty-box">

            <h5>No Events Registered Yet</h5>

            <p>
                Register for an event to see it here.
            </p>

        </div>

        <?php } ?>

    </div>

</div>

</body>
</html>