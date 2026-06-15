<?php
session_start();

$conn = new mysqli("localhost","root","","college_event_new");

if (!isset($_SESSION['student_id'])) {
    header("Location: student-login.html");
    exit();
}

$student_id = $_SESSION['student_id'];

/* GET REGISTERED EVENTS (BASED ON YOUR TABLE) */
$result = $conn->query("
    SELECT event_name, event_date, status 
    FROM registrations 
    WHERE student_id = $student_id
    ORDER BY event_date ASC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Attendance</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f4f7fc;
            font-family:Arial;
        }

        .header-box{
            background:linear-gradient(135deg,#2563eb,#7c3aed);
            color:white;
            padding:25px;
            border-radius:15px;
            text-align:center;
            margin:20px 0;
        }

        .card-box{
            background:white;
            border-radius:15px;
            padding:20px;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
            margin-bottom:15px;
            transition:0.3s;
        }

        .card-box:hover{
            transform:translateY(-5px);
        }

        .event-title{
            font-size:18px;
            font-weight:bold;
            color:#2563eb;
        }

        .badge-custom{
            padding:8px 12px;
            border-radius:8px;
            font-weight:bold;
        }

        .present{
            background:#10b981;
            color:white;
        }

        .pending{
            background:#f59e0b;
            color:white;
        }

        .absent{
            background:#ef4444;
            color:white;
        }
    </style>
</head>

<body>

<?php include("navbar.php"); ?>

<div class="container">

    <div class="header-box">
        <h2>📊 My Attendance</h2>
        <p class="mb-0">Track your event participation</p>
    </div>

    <?php if ($result && $result->num_rows > 0) { ?>

        <?php while($row = $result->fetch_assoc()) { ?>

            <div class="card-box">

                <div class="event-title">
                    <?php echo $row['event_name']; ?>
                </div>

                <p>📅 <?php echo $row['event_date']; ?></p>

                <?php
                $status = $row['status'];

                if ($status == "Approved" || $status == "Present") {
                    echo "<span class='badge-custom present'>Present</span>";
                } elseif ($status == "Rejected" || $status == "Absent") {
                    echo "<span class='badge-custom absent'>Absent</span>";
                } else {
                    echo "<span class='badge-custom pending'>Pending</span>";
                }
                ?>

            </div>

        <?php } ?>

    <?php } else { ?>

        <div class="alert alert-warning text-center">
            No attendance records found
        </div>

    <?php } ?>

</div>

</body>
</html>