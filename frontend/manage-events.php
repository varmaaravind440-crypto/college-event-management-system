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

/* ✅ FIXED QUERY (IMPORTANT) */
$result = $conn->query("
    SELECT * FROM events
    ORDER BY event_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Events</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">

    <style>
        body{
            background: linear-gradient(135deg,#eef2ff,#f8fafc);
            font-family: 'Segoe UI', sans-serif;
        }

        .header{
            background: linear-gradient(135deg,#2563eb,#7c3aed);
            color:white;
            padding:30px;
            border-radius:20px;
            margin:20px 0;
            text-align:center;
            box-shadow:0 10px 25px rgba(0,0,0,0.15);
        }

        .card-box{
            background:white;
            border-radius:18px;
            padding:25px;
            box-shadow:0 10px 25px rgba(0,0,0,0.08);
        }

        .table thead{
            background:linear-gradient(135deg,#2563eb,#7c3aed);
            color:white;
        }

        .btn-edit{
            background:#f59e0b;
            color:white;
        }

        .btn-delete{
            background:#ef4444;
            color:white;
        }

        .btn-edit:hover,
        .btn-delete:hover{
            opacity:0.9;
            color:white;
        }

        .event-name{
            font-weight:600;
            color:#1f2937;
        }

        .date-badge{
            background:#e0e7ff;
            color:#3730a3;
            padding:5px 10px;
            border-radius:8px;
            font-size:13px;
        }
    </style>
</head>

<body>

<div class="container py-4">

    <!-- HEADER -->
    <div class="header">
        <h2><i class="bi bi-calendar-event-fill"></i> Manage Events</h2>
        <p class="mb-0">View, edit and manage all created events</p>
    </div>

    <!-- TABLE -->
    <div class="card-box">

        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>Event Name</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            <?php
            if ($result && $result->num_rows > 0) {

                while ($row = $result->fetch_assoc()) {
            ?>

                <tr>
                    <td class="event-name">
                        <?php echo htmlspecialchars($row['event_name']); ?>
                    </td>

                    <td>
                        <span class="date-badge">
                            <?php echo $row['event_date']; ?>
                        </span>
                    </td>

                    <td>
                        <a href="edit-event.php?id=<?php echo $row['id']; ?>"
                            class="btn btn-warning btn-sm me-2">
                        <i class="bi bi-pencil-square"></i> Edit
                         </a>

                        <a href="../backend/delete-event.php?id=<?php echo $row['id']; ?>"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Are you sure you want to delete this event?');">
                             <i class="bi bi-trash-fill"></i> Delete
                             </a>
                    </td>
                </tr>

            <?php
                }
            } else {
            ?>

                <tr>
                    <td colspan="3" class="text-center text-muted">
                        No events found
                    </td>
                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>