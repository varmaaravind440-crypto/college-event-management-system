<?php
session_start();

$conn = new mysqli("localhost", "root", "", "college_event_new");

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    die("Invalid Request");
}

/* ✅ MUST MATCH HTML NAME="email" */
$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($email == "" || $password == "") {
    echo "<script>
        alert('Please enter Email and Password');
        window.location='../frontend/organizer-login.html';
    </script>";
    exit();
}

/* FETCH ORGANIZER */
$stmt = $conn->prepare("SELECT id, name, email, password FROM organizers WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows == 1) {

    $stmt->bind_result($id, $name, $db_email, $db_password);
    $stmt->fetch();

    if ($password === $db_password) {

        $_SESSION['organizer_id'] = $id;
        $_SESSION['organizer_name'] = $name;

        header("Location: ../frontend/organizer-dashboard.php");
        exit();

    } else {
        echo "<script>
            alert('Incorrect Password');
            window.location='../frontend/organizer-login.html';
        </script>";
        exit();
    }

} else {
    echo "<script>
        alert('Organizer Not Found');
        window.location='../frontend/organizer-login.html';
    </script>";
    exit();
}

$stmt->close();
$conn->close();
?>