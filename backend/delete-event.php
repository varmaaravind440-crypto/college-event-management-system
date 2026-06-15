<?php
session_start();

if (!isset($_SESSION['organizer_id'])) {
    header("Location: ../frontend/organizer-login.html");
    exit();
}

$conn = new mysqli("localhost", "root", "", "college_event_new");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if(isset($_GET['id'])){

    $id = (int)$_GET['id'];

    $sql = "DELETE FROM events WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if($stmt->execute()){

        echo "
        <script>
        alert('Event Deleted Successfully');
        window.location.href='../frontend/manage-events.php';
        </script>
        ";

    }else{

        echo "
        <script>
        alert('Delete Failed');
        window.location.href='../frontend/manage-events.php';
        </script>
        ";

    }
}

$conn->close();
?>