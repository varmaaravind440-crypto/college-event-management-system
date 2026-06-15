<?php
session_start();
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "college_event_new");

if ($conn->connect_error) {
    echo json_encode([
        "error" => "Database connection failed"
    ]);
    exit();
}

if (!isset($_SESSION['student_id'])) {
    echo json_encode([
        "error" => "Student not logged in"
    ]);
    exit();
}

$student_id = $_SESSION['student_id'];
$today = date("Y-m-d");

/* =========================
   REGISTERED EVENTS
========================= */

$stmt = $conn->prepare("
    SELECT
        id,
        event_name,
        event_date,
        status
    FROM registrations
    WHERE student_id = ?
    ORDER BY event_date DESC
");

$stmt->bind_param("i", $student_id);
$stmt->execute();

$result = $stmt->get_result();

$events = [];

while ($row = $result->fetch_assoc()) {
    $events[] = $row;
}

/* =========================
   REGISTERED EVENTS COUNT
========================= */

$registered = count($events);

/* =========================
   TOTAL AVAILABLE EVENTS
   (Shows total events in Events page)
========================= */

$eventCount = $conn->query("
    SELECT COUNT(*) AS total
    FROM events
");

$eventRow = $eventCount->fetch_assoc();

$upcoming = (int)$eventRow['total'];

/* =========================
   COMPLETED EVENTS
   Approved + Date Passed
========================= */

$completedQuery = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM registrations
    WHERE student_id = ?
    AND status = 'Approved'
    AND event_date < ?
");

$completedQuery->bind_param("is", $student_id, $today);
$completedQuery->execute();

$completedResult = $completedQuery->get_result();
$completedRow = $completedResult->fetch_assoc();

$completed = (int)$completedRow['total'];

/* =========================
   CERTIFICATES
========================= */

$certificates = $completed;

/* =========================
   RETURN JSON
========================= */

echo json_encode([
    "registered"   => $registered,
    "upcoming"     => $upcoming,
    "completed"    => $completed,
    "certificates" => $certificates,
    "events"       => $events
]);
?>