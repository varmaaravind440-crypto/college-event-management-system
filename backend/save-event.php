<?php
$conn = new mysqli("localhost", "root", "", "college_event_new");

if ($conn->connect_error) {
    die("Connection failed");
}

$event_name = $_POST['event_name'];
$event_date = $_POST['event_date'];
$description = $_POST['description'];

$sql = "INSERT INTO events (event_name, event_date, description)
        VALUES ('$event_name', '$event_date', '$description')";

if ($conn->query($sql) === TRUE) {
    echo "Event Created Successfully!";
    echo "<br><a href='../frontend/create-event.php'>Go Back</a>";
} else {
    echo "Error: " . $conn->error;
}
?>