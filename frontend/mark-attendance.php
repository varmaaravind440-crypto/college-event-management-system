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

/* LOAD EVENTS */
$events = $conn->query("SELECT * FROM events ORDER BY event_date DESC");

/* SELECT EVENT */
$event_id = $_GET['event_id'] ?? null;

/* LOAD STUDENTS FOR EVENT */
$students = null;

if ($event_id) {
    $students = $conn->query("
        SELECT r.student_id, s.student_name
        FROM registrations r
        JOIN students s ON r.student_id = s.id
        WHERE r.event_id = $event_id
    ");
}

/* SAVE ATTENDANCE */
if (isset($_POST['mark'])) {

    $student_id = $_POST['student_id'];
    $event_id = $_POST['event_id'];
    $status = $_POST['status'];

    $check = $conn->query("
        SELECT * FROM attendance 
        WHERE student_id=$student_id AND event_id=$event_id
    ");

    if ($check->num_rows > 0) {
        $conn->query("
            UPDATE attendance 
            SET status='$status'
            WHERE student_id=$student_id AND event_id=$event_id
        ");
    } else {
        $conn->query("
            INSERT INTO attendance (student_id, event_id, status)
            VALUES ($student_id, $event_id, '$status')
        ");
    }

    echo "<script>alert('Attendance Updated');window.location.href='mark-attendance.php?event_id=$event_id';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Mark Attendance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

    <h2 class="text-center">📋 Mark Attendance</h2>

    <!-- SELECT EVENT -->
    <form method="GET" class="mb-4">
        <select name="event_id" class="form-control" onchange="this.form.submit()">
            <option value="">Select Event</option>
            <?php while($e = $events->fetch_assoc()) { ?>
                <option value="<?php echo $e['id']; ?>"
                    <?php if($event_id == $e['id']) echo "selected"; ?>>
                    <?php echo $e['event_name']; ?>
                </option>
            <?php } ?>
        </select>
    </form>

    <!-- STUDENT LIST -->
    <?php if ($students) { ?>

        <table class="table table-bordered">
            <tr>
                <th>Student</th>
                <th>Mark Attendance</th>
                <th>Action</th>
            </tr>

            <?php while($s = $students->fetch_assoc()) { ?>

                <tr>
                    <form method="POST">
                        <td>
                            <?php echo $s['student_name']; ?>
                            <input type="hidden" name="student_id" value="<?php echo $s['student_id']; ?>">
                            <input type="hidden" name="event_id" value="<?php echo $event_id; ?>">
                        </td>

                        <td>
                            <select name="status" class="form-control">
                                <option value="Present">Present</option>
                                <option value="Absent">Absent</option>
                            </select>
                        </td>

                        <td>
                            <button name="mark" class="btn btn-success">Save</button>
                        </td>
                    </form>
                </tr>

            <?php } ?>

        </table>

    <?php } ?>

</div>

</body>
</html>