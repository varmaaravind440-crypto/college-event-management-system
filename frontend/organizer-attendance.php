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

/*
FETCH ALL REGISTRATIONS
APPROVED -> PRESENT
REJECTED -> ABSENT
PENDING -> PENDING
*/

$result = $conn->query("
SELECT
    students.name,
    students.email,
    registrations.event_name,
    registrations.status

FROM registrations

LEFT JOIN students
ON registrations.student_id = students.id

ORDER BY registrations.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Attendance Records</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:linear-gradient(135deg,#eef2ff,#f8fafc);
    font-family:'Segoe UI',sans-serif;
}

.header{
    background:linear-gradient(135deg,#2563eb,#7c3aed);
    color:white;
    padding:30px;
    border-radius:20px;
    text-align:center;
    margin:25px 0;
    box-shadow:0 10px 25px rgba(0,0,0,.15);
}

.card-box{
    background:white;
    border-radius:20px;
    padding:25px;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
}

.table thead{
    background:linear-gradient(135deg,#2563eb,#7c3aed);
    color:white;
}

.badge{
    padding:8px 12px;
    border-radius:10px;
}

</style>

</head>

<body>

<div class="container">

    <div class="header">
        <h2>📊 Attendance Records</h2>
        <p class="mb-0">Student Attendance Status</p>
    </div>

    <div class="card-box">

        <table class="table table-bordered table-hover">

            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Email</th>
                    <th>Event Name</th>
                    <th>Attendance Status</th>
                </tr>
            </thead>

            <tbody>

            <?php
            if($result && $result->num_rows > 0){

                while($row = $result->fetch_assoc()){
            ?>

                <tr>

                    <td>
                        <?php echo htmlspecialchars($row['name']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['email']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['event_name']); ?>
                    </td>

                    <td>

                    <?php

                    $status = strtolower(trim($row['status']));

                    if($status == "approved"){
                        echo "<span class='badge bg-success'>Present</span>";
                    }
                    elseif($status == "rejected"){
                        echo "<span class='badge bg-danger'>Absent</span>";
                    }
                    else{
                        echo "<span class='badge bg-warning text-dark'>Pending</span>";
                    }

                    ?>

                    </td>

                </tr>

            <?php
                }

            } else {
            ?>

                <tr>
                    <td colspan="4" class="text-center">
                        No Records Found
                    </td>
                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

    <br>

    <a href="organizer-dashboard.php" class="btn btn-secondary">
        ← Back to Dashboard
    </a>

</div>

</body>
</html>