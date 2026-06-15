<?php
session_start();

$conn = new mysqli("localhost", "root", "", "college_event_new");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($email == '' || $password == '') {
    die("❌ Please enter email and password");
}

$stmt = $conn->prepare("SELECT * FROM students WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {

    $row = $result->fetch_assoc();

    if (password_verify($password, $row['password'])) {

        // SESSION SET (IMPORTANT)
        $_SESSION['student_id'] = $row['id'];
        $_SESSION['student_name'] = $row['name'];

        // FIX PATH (IMPORTANT)
        header("Location: ../frontend/student-dashboard.php");
        exit();

    } else {
        echo "❌ Incorrect Password";
    }

} else {
    echo "❌ User Not Found";
}

$conn->close();
?>