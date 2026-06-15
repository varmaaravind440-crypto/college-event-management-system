<?php

// Database Connection
$conn = new mysqli("localhost", "root", "", "college_event_new");

// Check Connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get Form Data
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$department = $_POST['department'] ?? '';
$phone = $_POST['phone'] ?? '';

// Hash Password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insert Query
$sql = "INSERT INTO students
        (name, email, password, department, phone)
        VALUES
        ('$name', '$email', '$hashedPassword', '$department', '$phone')";

if ($conn->query($sql) === TRUE) {
?>

<!DOCTYPE html>
<html>
<head>

    <title>Registration Successful</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

    body{
        background:linear-gradient(135deg,#2563eb,#7c3aed);
        height:100vh;
        display:flex;
        justify-content:center;
        align-items:center;
        font-family:'Segoe UI',sans-serif;
    }

    .success-box{
        background:white;
        padding:40px;
        border-radius:20px;
        text-align:center;
        width:450px;
        box-shadow:0 10px 25px rgba(0,0,0,.2);
    }

    .success-box h2{
        color:#10b981;
        font-weight:700;
        margin-bottom:15px;
    }

    .btn-login{
        background:#2563eb;
        color:white;
        border:none;
        padding:12px 25px;
        border-radius:10px;
        text-decoration:none;
        font-weight:600;
    }

    .btn-login:hover{
        background:#1d4ed8;
        color:white;
    }

    </style>

</head>

<body>

<div class="success-box">

    <h2>✅ Registration Successful!</h2>

    <p>
        Your account has been created successfully.
    </p>

    <p>
        Click below to login.
    </p>

    <a href="../frontend/student-login.html" class="btn-login">
        Go To Login
    </a>

</div>

</body>
</html>

<?php

} else {

    echo "❌ Error: " . $conn->error;

}

$conn->close();

?>