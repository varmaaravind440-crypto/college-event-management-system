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

/*
SHOW ALL REGISTRATIONS
APPROVED = PRESENT
REJECTED = ABSENT
PENDING = PENDING
*/

$result = $conn->query("
    SELECT student_id, event_name, status
    FROM registrations
    ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Attendance Management</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">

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
    margin-bottom:25px;
    box-shadow:0 10px 25px rgba(0,0,0,.15);
}

.attendance-card{
    background:white;
    border-radius:20px;
    padding:25px;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
}

.table thead{
    background:linear-gradient(135deg,#2563eb,#7c3aed);
    color:white;
}

.student-id{
    font-weight:600;
    color:#2563eb;
}

.event-name{
    font-weight:600;
}

.empty-box{
    text-align:center;
    padding:30px;
    color:#6b7280;
}

.badge{
    padding:8px 15px;
    border-radius:20px;
    font-size:14px;
}

</style>

</head>

<body>

<div class="container py-4">

    <div class="header">
        <h2>
            <i class="bi bi-check2-square"></i>
            Attendance Management
        </h2>

        <p class="mb-0">
            Track participant attendance
        </p>
    </div>

    <div class="attendance-card">

        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Event Name</th>
                    <th>Registration Status</th>
                    <th>Attendance Status</th>
                </tr>
            </thead>

            <tbody>

            <?php
            if($result && $result->num_rows > 0){

                while($row = $result->fetch_assoc()){
            ?>

                <tr>

                    <td class="student-id">
                        <?php echo $row['student_id']; ?>
                    </td>

                    <td class="event-name">
                        <?php echo htmlspecialchars($row['event_name']); ?>
                    </td>

                    <td>

                        <?php

                        $status = strtolower(trim($row['status']));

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

                    <td>

                        <?php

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
                    <td colspan="4">
                        <div class="empty-box">
                            No registrations found
                        </div>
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