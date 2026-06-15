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

$student_id = $_SESSION['student_id'];

$result = $conn->query("
SELECT * FROM students
WHERE id='$student_id'
");

$student = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Student Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">

<style>

body{
    background:#f4f7fc;
    font-family:'Segoe UI',sans-serif;
}

.profile-header{
    background:linear-gradient(135deg,#2563eb,#7c3aed);
    color:white;
    padding:30px;
    border-radius:20px;
    margin-bottom:30px;
    box-shadow:0 8px 20px rgba(0,0,0,.15);
}

.profile-card{
    border:none;
    border-radius:25px;
    overflow:hidden;
    background:white;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
}

.profile-avatar{
    width:120px;
    height:120px;
    border-radius:50%;
    background:linear-gradient(135deg,#2563eb,#7c3aed);
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    font-size:55px;
    margin:auto;
}

.info-row{
    padding:15px 0;
    border-bottom:1px solid #e5e7eb;
}

.info-row:last-child{
    border-bottom:none;
}

.info-label{
    font-weight:700;
    color:#374151;
}

.info-value{
    color:#6b7280;
}

.edit-btn{
    background:linear-gradient(135deg,#10b981,#059669);
    border:none;
    color:white;
    padding:12px 25px;
    border-radius:12px;
    text-decoration:none;
    font-weight:600;
    transition:.3s;
}

.edit-btn:hover{
    color:white;
    transform:translateY(-2px);
}

</style>

</head>

<body>

<?php include("navbar.php"); ?>

<div class="container-fluid px-4 py-4">

    <div class="profile-header">
        <h1>👤 Student Profile</h1>
        <p class="mb-0">
            View your personal information and account details.
        </p>
    </div>

    <div class="row justify-content-center">

        <div class="col-lg-7">

            <div class="card profile-card">

                <div class="card-body p-5">

                    <div class="text-center mb-4">

                        <div class="profile-avatar">
                            <i class="bi bi-person-fill"></i>
                        </div>

                        <h3 class="mt-3">
                            <?php echo htmlspecialchars($student['name']); ?>
                        </h3>

                        <p class="text-muted">
                            Student Account
                        </p>

                    </div>

                    <div class="info-row row">
                        <div class="col-md-4 info-label">
                            Full Name
                        </div>
                        <div class="col-md-8 info-value">
                            <?php echo htmlspecialchars($student['name']); ?>
                        </div>
                    </div>

                    <div class="info-row row">
                        <div class="col-md-4 info-label">
                            Email
                        </div>
                        <div class="col-md-8 info-value">
                            <?php echo htmlspecialchars($student['email']); ?>
                        </div>
                    </div>

                    <div class="info-row row">
                        <div class="col-md-4 info-label">
                            Department
                        </div>
                        <div class="col-md-8 info-value">
                            <?php echo htmlspecialchars($student['department']); ?>
                        </div>
                    </div>

                    <div class="info-row row">
                        <div class="col-md-4 info-label">
                            Phone Number
                        </div>
                        <div class="col-md-8 info-value">
                            <?php echo htmlspecialchars($student['phone']); ?>
                        </div>
                    </div>

                    <div class="text-center mt-4">

                        <a href="#" class="edit-btn">
                            <i class="bi bi-pencil-square"></i>
                            Edit Profile
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>