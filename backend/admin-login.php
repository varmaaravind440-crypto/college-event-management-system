<?php
session_start();

$conn = new mysqli("localhost", "root", "", "college_event_new");

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    die("Invalid Request");
}

/* MUST MATCH HTML name="email" */
$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($email == "" || $password == "") {
    echo "<script>
        alert('Please enter Email and Password');
        window.location='../frontend/admin-login.html';
    </script>";
    exit();
}

/* FETCH ADMIN */
$stmt = $conn->prepare("SELECT id, email, password FROM admin WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows == 1) {

    $stmt->bind_result($id, $db_email, $db_password);
    $stmt->fetch();

    if ($password === $db_password) {

        $_SESSION['admin'] = $db_email;
        $_SESSION['admin_id'] = $id;

        header("Location: ../frontend/admin-dashboard.php");
        exit();

    } else {
        echo "<script>
            alert('Incorrect Password');
            window.location='../frontend/admin-login.html';
        </script>";
        exit();
    }

} else {
    echo "<script>
        alert('Admin Not Found');
        window.location='../frontend/admin-login.html';
    </script>";
    exit();
}

$stmt->close();
$conn->close();
?>