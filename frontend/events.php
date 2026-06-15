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

$result = $conn->query("SELECT * FROM events ORDER BY event_date ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Available Events</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">

    <style>
        body{
            background:#f4f6f9;
            font-family:'Segoe UI',sans-serif;
        }

        .header-box{
            background:linear-gradient(135deg,#2563eb,#7c3aed);
            color:white;
            padding:30px;
            border-radius:20px;
            text-align:center;
            margin:25px 0;
            box-shadow:0 10px 25px rgba(0,0,0,0.15);
        }

        .event-card{
            border:none;
            border-radius:15px;
            background:white;
            box-shadow:0 6px 15px rgba(0,0,0,0.10);
            transition:0.3s;
            height:100%;
        }

        .event-card:hover{
            transform:translateY(-6px);
        }

        .event-body{
            padding:20px;
        }

        .event-title{
            font-size:18px;
            font-weight:700;
            color:#2563eb;
            margin-bottom:10px;
        }

        .event-info{
            margin-bottom:8px;
            color:#444;
            font-size:14px;
        }

        .register-btn{
            width:100%;
            padding:10px;
            border-radius:10px;
            background:linear-gradient(135deg,#10b981,#059669);
            color:white;
            font-weight:600;
            text-decoration:none;
            display:block;
            text-align:center;
            margin-top:10px;
        }

        .register-btn:hover{
            color:white;
        }

        .empty-box{
            text-align:center;
            padding:50px;
            background:white;
            border-radius:15px;
        }
    </style>
</head>

<body>

<?php include("navbar.php"); ?>

<div class="container">

    <!-- HEADER -->
    <div class="header-box">
        <h2>🎉 Available College Events</h2>
        <p class="mb-0">Register and participate in events</p>
    </div>

    <div class="row g-4">

        <?php if ($result && $result->num_rows > 0) { ?>

            <?php while ($row = $result->fetch_assoc()) { ?>

                <?php
                    // FIX EMPTY VENUE ISSUE
                    $venue = $row['event_location'];

                    if ($venue == "" || $venue == null) {
                        $venue = "College Campus";
                    }

                    // OPTIONAL NORMALIZATION
                    $venue = strtolower($venue);

                    if (strpos($venue, "seminar") !== false) {
                        $venue = "Seminar Hall";
                    } elseif (strpos($venue, "auditorium") !== false) {
                        $venue = "Auditorium";
                    } elseif (strpos($venue, "lab") !== false) {
                        $venue = "Lab";
                    } elseif (strpos($venue, "ground") !== false) {
                        $venue = "College Ground";
                    } else {
                        $venue = ucfirst($venue);
                    }
                ?>

                <div class="col-md-4">

                    <div class="event-card">

                        <div class="event-body">

                            <div class="event-title">
                                <?php echo htmlspecialchars($row['event_name']); ?>
                            </div>

                            <div class="event-info">
                                📅 <b>Date:</b> <?php echo $row['event_date']; ?>
                            </div>

                            <div class="event-info">
                                📍 <b>Venue:</b> <?php echo $venue; ?>
                            </div>

                            <div class="event-info">
                                📝 <b>Details:</b> <?php echo htmlspecialchars($row['description']); ?>
                            </div>

                            <a href="event-registration.php?event_id=<?php echo $row['id']; ?>"
                               class="register-btn">
                                🎯 Register Now
                            </a>

                        </div>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="col-12">
                <div class="empty-box">
                    <h4>No Events Available</h4>
                </div>
            </div>

        <?php } ?>

    </div>

</div>

</body>
</html>