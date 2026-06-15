<?php
session_start();

/* ORGANIZER LOGIN CHECK */
if (!isset($_SESSION['organizer_id'])) {
    header("Location: organizer-login.html");
    exit();
}

/* DB CONNECTION */
$conn = new mysqli("localhost", "root", "", "college_event_new");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

/* INSERT EVENT */
if (isset($_POST['create_event'])) {

    $event_name = $_POST['event_name'];
    $event_date = $_POST['event_date'];
    $venue = $_POST['venue'];
    $description = $_POST['description'];

    /* IMPORTANT:
       Your DB column is "description" NOT event_description
    */

    $stmt = $conn->prepare("
        INSERT INTO events (event_name, event_date, event_location, description)
        VALUES (?, ?, ?, ?)
    ");

    $stmt->bind_param("ssss", $event_name, $event_date, $venue, $description);

    if ($stmt->execute()) {
        $message = "Event Created Successfully!";
    } else {
        $message = "Error creating event!";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Create Event</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">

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
    text-align:center;
    box-shadow:0 10px 20px rgba(0,0,0,0.15);
}

.form-card{
    background:white;
    border-radius:20px;
    padding:30px;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
}

.form-control{
    border-radius:12px;
    padding:12px;
}

.form-label{
    font-weight:600;
}

.create-btn{
    background:linear-gradient(135deg,#2563eb,#7c3aed);
    border:none;
    color:white;
    padding:12px 25px;
    border-radius:12px;
    font-weight:600;
}

.create-btn:hover{
    opacity:0.9;
}

</style>

</head>

<body>

<div class="container py-4">

<!-- HEADER -->
<div class="header">
    <h1>
        <i class="bi bi-calendar-plus-fill"></i>
        Create New Event
    </h1>
    <p class="mb-0">Add and manage college events</p>
</div>

<!-- MESSAGE -->
<?php if($message != "") { ?>
    <div class="alert alert-success text-center">
        <?php echo $message; ?>
    </div>
<?php } ?>

<!-- FORM -->
<div class="form-card">

<form method="POST">

    <div class="mb-3">
        <label class="form-label">Event Name</label>
        <input type="text" name="event_name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Event Date</label>
        <input type="date" name="event_date" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Venue</label>
        <input type="text" name="venue" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="5" required></textarea>
    </div>

    <button type="submit" name="create_event" class="create-btn w-100">
        <i class="bi bi-plus-circle-fill"></i>
        Create Event
    </button>

</form>

</div>

<br>

<a href="organizer-dashboard.php" class="btn btn-secondary">
    Back
</a>

</div>

</body>
</html>