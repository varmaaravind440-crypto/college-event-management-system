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
SELECT * FROM registrations
WHERE student_id='$student_id'
AND status='Approved'
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Certificates</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">

<style>

body{
    background:#f4f7fc;
    font-family:'Segoe UI',sans-serif;
}

.page-header{
    background:linear-gradient(135deg,#2563eb,#7c3aed);
    color:white;
    padding:30px;
    border-radius:20px;
    margin-bottom:30px;
    box-shadow:0 8px 20px rgba(0,0,0,.15);
}

.certificate-card{
    border:none;
    border-radius:20px;
    overflow:hidden;
    transition:.3s;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
}

.certificate-card:hover{
    transform:translateY(-5px);
}

.certificate-icon{
    font-size:60px;
    color:#f59e0b;
}

.download-btn{
    display:inline-block;
    padding:10px 20px;
    border-radius:12px;
    text-decoration:none;
    color:white;
    font-weight:600;
    background:linear-gradient(135deg,#10b981,#059669);
    transition:.3s;
}

.download-btn:hover{
    color:white;
    transform:translateY(-2px);
}

.empty-box{
    background:white;
    padding:40px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
}

</style>

</head>

<body>

<?php include("navbar.php"); ?>

<div class="container-fluid px-4 py-4">

    <div class="page-header">
        <h1>🏆 My Certificates</h1>
        <p class="mb-0">
            Download certificates earned from approved events.
        </p>
    </div>

    <div class="row g-4">

    <?php
    if ($result && $result->num_rows > 0) {

        while($row = $result->fetch_assoc()) {
    ?>

        <div class="col-md-4">

            <div class="card certificate-card">

                <div class="card-body text-center p-4">

                    <i class="bi bi-award-fill certificate-icon"></i>

                    <h4 class="mt-3">
                        <?php echo $row['event_name']; ?>
                    </h4>

                    <p class="text-muted">
                        Certificate Available
                    </p>

                    <a
                    href="../backend/generate-certificate.php?event=<?php echo urlencode($row['event_name']); ?>"
                    class="download-btn">

                        <i class="bi bi-download"></i>
                        Download Certificate

                    </a>

                </div>

            </div>

        </div>

    <?php
        }

    } else {
    ?>

        <div class="col-12">

            <div class="empty-box">

                <i class="bi bi-award fs-1 text-secondary"></i>

                <h4 class="mt-3">
                    No Certificates Available
                </h4>

                <p class="text-muted">
                    Complete and get approval for events to earn certificates.
                </p>

            </div>

        </div>

    <?php
    }
    ?>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>