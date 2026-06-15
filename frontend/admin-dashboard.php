<?php
session_start();

/* =========================
   SESSION CHECK (IMPORTANT)
========================= */
if (!isset($_SESSION['admin'])) {
    header("Location: admin-login.html");
    exit();
}

/* =========================
   DATABASE CONNECTION
========================= */
$conn = new mysqli("localhost", "root", "", "college_event_new");

/* CONNECTION CHECK */
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* =========================
   SAFE QUERIES
========================= */

/* Pending Requests */
$pending_count = 0;
$result = $conn->query("SELECT * FROM registrations WHERE status='Pending'");
if ($result) {
    $pending_count = $result->num_rows;
}

/* Total Requests */
$total_requests = 0;
$total_result = $conn->query("SELECT COUNT(*) AS total FROM registrations");
if ($total_result) {
    $total_requests = $total_result->fetch_assoc()['total'];
}

/* Approved Requests */
$approved_count = 0;
$approved_result = $conn->query("SELECT COUNT(*) AS approved FROM registrations WHERE status='Approved'");
if ($approved_result) {
    $approved_count = $approved_result->fetch_assoc()['approved'];
}

/* Rejected Requests */
$rejected_count = 0;
$rejected_result = $conn->query("SELECT COUNT(*) AS rejected FROM registrations WHERE status='Rejected'");
if ($rejected_result) {
    $rejected_count = $rejected_result->fetch_assoc()['rejected'];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">

<style>

body{
    background:#f4f7fc;
    font-family:'Segoe UI',sans-serif;
}

.dashboard-header{
    background:linear-gradient(135deg,#2563eb,#7c3aed);
    color:white;
    padding:30px;
    border-radius:20px;
    margin-bottom:30px;
    box-shadow:0 8px 20px rgba(0,0,0,.15);
}

.stat-card{
    border:none;
    border-radius:20px;
    color:white;
    transition:.3s;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
}

.stat-card:hover{
    transform:translateY(-5px);
}

.card-1{ background:linear-gradient(135deg,#2563eb,#1d4ed8); }
.card-2{ background:linear-gradient(135deg,#10b981,#059669); }
.card-3{ background:linear-gradient(135deg,#ef4444,#dc2626); }
.card-4{ background:linear-gradient(135deg,#f59e0b,#d97706); }

.table-card{
    background:white;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
}

.table thead{
    background:linear-gradient(135deg,#2563eb,#7c3aed);
    color:white;
}

.table tbody tr:hover{
    background:#f8fafc;
}

.btn-approve{
    background:#10b981;
    color:white;
    border:none;
}

.btn-reject{
    background:#ef4444;
    color:white;
    border:none;
}

.logout-btn{
    background:linear-gradient(135deg,#ef4444,#dc2626);
    color:white;
    border:none;
    border-radius:12px;
    padding:12px 25px;
    text-decoration:none;
    font-weight:600;
}

.logout-btn:hover{
    color:white;
}

</style>

</head>

<body>

<div class="container-fluid px-4 py-4">

    <!-- HEADER -->
    <div class="dashboard-header">
        <h1><i class="bi bi-shield-lock-fill"></i> Admin Dashboard</h1>
        <p class="mb-0">Manage student event registrations and approvals.</p>
    </div>

    <!-- STATS -->
    <div class="row g-4 mb-4">

        <div class="col-md-3">
            <div class="card stat-card card-1 text-center p-4">
                <h2><?php echo $total_requests; ?></h2>
                <p>Total Requests</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card card-2 text-center p-4">
                <h2><?php echo $approved_count; ?></h2>
                <p>Approved</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card card-3 text-center p-4">
                <h2><?php echo $rejected_count; ?></h2>
                <p>Rejected</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card card-4 text-center p-4">
                <h2><?php echo $pending_count; ?></h2>
                <p>Pending</p>
            </div>
        </div>

    </div>

    <!-- TABLE -->
    <div class="table-card">

        <div class="p-3">
            <h4><i class="bi bi-list-check"></i> Pending Event Requests</h4>
        </div>

        <table class="table table-hover mb-0">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Student ID</th>
                    <th>Event Name</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

            <?php
            if ($result && $result->num_rows > 0) {

                while ($row = $result->fetch_assoc()) {
            ?>

                <tr>
                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                    <td><?php echo htmlspecialchars($row['student_id']); ?></td>
                    <td><?php echo htmlspecialchars($row['event_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['event_date']); ?></td>
                    <td>
                        <span class="badge bg-warning text-dark">Pending</span>
                    </td>
                    <td>

                        <a href="../backend/update-status.php?id=<?php echo intval($row['id']); ?>&status=Approved"
                           class="btn btn-approve btn-sm">
                            <i class="bi bi-check-circle"></i> Approve
                        </a>

                        <a href="../backend/update-status.php?id=<?php echo intval($row['id']); ?>&status=Rejected"
                           class="btn btn-reject btn-sm">
                            <i class="bi bi-x-circle"></i> Reject
                        </a>

                    </td>
                </tr>

            <?php
                }
            } else {
                echo "<tr><td colspan='6' class='text-center p-4'>No pending requests found.</td></tr>";
            }
            ?>

            </tbody>

        </table>

    </div>

    <!-- LOGOUT -->
    <div class="mt-4">
        <a href="../backend/logout.php" class="logout-btn">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>