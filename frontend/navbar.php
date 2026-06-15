<?php
// ensure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// security check
if (!isset($_SESSION['student_id'])) {
    header("Location: student-login.html");
    exit();
}
?>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">

<style>

.custom-navbar{
    background:linear-gradient(135deg,#2563eb,#7c3aed);
    padding:12px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 4px 15px rgba(0,0,0,.15);
    border-radius:0 0 15px 15px;
    margin-bottom:20px;
}

.nav-left{
    display:flex;
    align-items:center;
    gap:10px;
    flex-wrap:wrap;
}

.logo{
    color:white;
    font-size:22px;
    font-weight:bold;
    margin-right:20px;
}

.custom-navbar a{
    color:white;
    text-decoration:none;
    padding:10px 16px;
    border-radius:10px;
    font-weight:600;
    transition:all .3s ease;
}

.custom-navbar a:hover{
    background:rgba(255,255,255,.2);
    transform:translateY(-2px);
}

/* ACTIVE SAFE LINKS */
.custom-navbar a.active{
    background:rgba(255,255,255,.25);
}

/* Logout */
.logout-link{
    background:#dc2626;
    padding:10px 16px;
    border-radius:10px;
    color:white !important;
    text-decoration:none;
    font-weight:600;
    transition:all .3s ease;
}

.logout-link:hover{
    background:#b91c1c !important;
    transform:translateY(-2px);
}

@media(max-width:768px){
    .custom-navbar{
        flex-direction:column;
        align-items:center;
        gap:15px;
        padding:15px;
    }

    .nav-left{
        justify-content:center;
    }

    .logo{
        margin-right:0;
        margin-bottom:10px;
    }
}

</style>

<div class="custom-navbar">

    <div class="nav-left">

        <span class="logo">
            🎓 Student Portal
        </span>

        <!-- FIXED SAFE LINKS -->
        <a href="student-dashboard.php">
            <i class="bi bi-speedometer2"></i>
            Dashboard
        </a>

        <a href="events.php">
            <i class="bi bi-calendar-event"></i>
            Events
        </a>

        <a href="my-attendance.php">
            <i class="bi bi-check2-square"></i>
            Attendance
        </a>

        <a href="certificate.php">
            <i class="bi bi-award"></i>
            Certificates
        </a>

        <a href="profile.php">
            <i class="bi bi-person-circle"></i>
            Profile
        </a>

    </div>

    <!-- ABSOLUTE LOGOUT PATH (NO 404 EVER) -->
    <a href="/college-event-management-system/backend/logout.php" class="logout-link">
        <i class="bi bi-box-arrow-right"></i>
        Logout
    </a>

</div>