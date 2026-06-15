<?php
session_start();

if (!isset($_SESSION['organizer_id'])) {
    header("Location: organizer-login.html");
    exit();
}

$conn = new mysqli("localhost","root","","college_event_new");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$totalRegistrations = 0;
$approved = 0;
$pending = 0;
$rejected = 0;

$r1 = $conn->query("SELECT COUNT(*) total FROM registrations");
if($r1){
    $totalRegistrations = $r1->fetch_assoc()['total'];
}

$r2 = $conn->query("SELECT COUNT(*) total FROM registrations WHERE status='Approved'");
if($r2){
    $approved = $r2->fetch_assoc()['total'];
}

$r3 = $conn->query("SELECT COUNT(*) total FROM registrations WHERE status='Pending'");
if($r3){
    $pending = $r3->fetch_assoc()['total'];
}

$r4 = $conn->query("SELECT COUNT(*) total FROM registrations WHERE status='Rejected'");
if($r4){
    $rejected = $r4->fetch_assoc()['total'];
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Reports</title>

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
    padding:30px;
    border-radius:20px;
    margin-bottom:25px;
    box-shadow:0 8px 20px rgba(0,0,0,.15);
}

.report-card{
    border:none;
    border-radius:20px;
    color:white;
    padding:25px;
    transition:.3s;
    box-shadow:0 5px 15px rgba(0,0,0,.10);
}

.report-card:hover{
    transform:translateY(-5px);
}

.card1{
    background:linear-gradient(135deg,#2563eb,#1d4ed8);
}

.card2{
    background:linear-gradient(135deg,#10b981,#059669);
}

.card3{
    background:linear-gradient(135deg,#f59e0b,#d97706);
}

.card4{
    background:linear-gradient(135deg,#ef4444,#dc2626);
}

.icon{
    font-size:40px;
}

.summary-box{
    background:white;
    padding:25px;
    border-radius:20px;
    margin-top:30px;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
}

</style>

</head>

<body>

<div class="container py-4">

<div class="header">
    <h1>
        <i class="bi bi-bar-chart-fill"></i>
        Reports & Statistics
    </h1>

    <p class="mb-0">
        Event registration overview
    </p>
</div>

<div class="row g-4">

    <div class="col-md-3">
        <div class="report-card card1">
            <i class="bi bi-people-fill icon"></i>
            <h2><?php echo $totalRegistrations; ?></h2>
            <p>Total Registrations</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="report-card card2">
            <i class="bi bi-check-circle-fill icon"></i>
            <h2><?php echo $approved; ?></h2>
            <p>Approved</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="report-card card3">
            <i class="bi bi-hourglass-split icon"></i>
            <h2><?php echo $pending; ?></h2>
            <p>Pending</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="report-card card4">
            <i class="bi bi-x-circle-fill icon"></i>
            <h2><?php echo $rejected; ?></h2>
            <p>Rejected</p>
        </div>
    </div>

</div>

<div class="summary-box">

    <h3>📊 Report Summary</h3>

    <hr>

    <p>
        <strong>Total Registrations:</strong>
        <?php echo $totalRegistrations; ?>
    </p>

    <p>
        <strong>Approved Registrations:</strong>
        <?php echo $approved; ?>
    </p>

    <p>
        <strong>Pending Registrations:</strong>
        <?php echo $pending; ?>
    </p>

    <p>
        <strong>Rejected Registrations:</strong>
        <?php echo $rejected; ?>
    </p>

</div>

<div class="mt-4">

    <a href="organizer-dashboard.php" class="btn btn-primary btn-lg">
        <i class="bi bi-arrow-left-circle"></i>
        Back to Dashboard
    </a>

</div>

</div>

</body>
</html>