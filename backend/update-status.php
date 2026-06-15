<?php
session_start();

$conn = new mysqli("localhost", "root", "", "college_event_new");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = intval($_GET['id']);
$status = $_GET['status'];

/* SAFETY CHECK */
if ($status != "Approved" && $status != "Rejected") {
    die("Invalid status");
}

/* UPDATE STATUS */
$sql = "UPDATE registrations SET status='$status' WHERE id=$id";

if ($conn->query($sql) === TRUE) {

    header("Location: ../frontend/admin-dashboard.php");
    exit();

} else {

    echo "Error updating status: " . $conn->error;

}

$conn->close();
?>