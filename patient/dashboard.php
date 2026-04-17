<?php
session_start();
require_once("../config/db.php");

// ==========================
// ACCESS CONTROL
// ==========================
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'patient') {
    header("Location: ../login.php");
    exit();
}

$patient_id = $_SESSION['user_id'];
$userName = $_SESSION['user_name'] ?? 'Patient';

// ==========================
// FETCH DATA
// ==========================

// Total Appointments
$totalQuery = $conn->prepare("SELECT COUNT(*) AS total FROM appointments WHERE patient_id=?");
$totalQuery->bind_param("i", $patient_id);
$totalQuery->execute();
$totalResult = $totalQuery->get_result()->fetch_assoc();
$totalAppointments = $totalResult['total'] ?? 0;

// Upcoming Appointments
$today = date("Y-m-d");
$upcomingQuery = $conn->prepare("
    SELECT COUNT(*) AS total 
    FROM appointments 
    WHERE patient_id=? AND appointment_date >= ?
");
$upcomingQuery->bind_param("is", $patient_id, $today);
$upcomingQuery->execute();
$upcomingResult = $upcomingQuery->get_result()->fetch_assoc();
$upcomingAppointments = $upcomingResult['total'] ?? 0;

// Appointment List
$listQuery = $conn->prepare("
    SELECT a.*, u.name AS doctor_name
    FROM appointments a
    JOIN users u ON a.doctor_id = u.id
    WHERE a.patient_id=?
    ORDER BY appointment_date DESC
");
$listQuery->bind_param("i", $patient_id);
$listQuery->execute();
$appointments = $listQuery->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>Patient Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(135deg, #198754, #0d6efd);
    font-family: 'Poppins', sans-serif;
    color: white;
}

.dashboard-box {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(10px);
    padding: 30px;
    border-radius: 20px;
    margin-top: 30px;
}

.card-custom {
    background: rgba(255,255,255,0.15);
    padding: 25px;
    border-radius: 20px;
    text-align: center;
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    transition: 0.3s;
}

.card-custom:hover {
    transform: translateY(-5px);
}

.card-custom h3 {
    font-size: 35px;
    font-weight: bold;
}

.table {
    background: white;
    color: black;
    border-radius: 10px;
    overflow: hidden;
}

.btn-logout {
    background: #dc3545;
    border-radius: 20px;
    padding: 6px 18px;
    text-decoration: none;
    color: white;
}
</style>
</head>
<body>

<div class="container mt-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center">
        <h2>Welcome, <?= htmlspecialchars($userName); ?> 👋</h2>
        <a href="../logout.php" class="btn-logout">Logout</a>
    </div>

    <!-- Cards -->
    <div class="row mt-4 g-4">
        <div class="col-md-6">
            <div class="card-custom">
                <h3><?= $totalAppointments; ?></h3>
                <p>Total Appointments</p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card-custom">
                <h3><?= $upcomingAppointments; ?></h3>
                <p>Upcoming Appointments</p>
            </div>
        </div>
    </div>

    <!-- Appointment History -->
    <div class="dashboard-box mt-5">
        <h4>📅 Appointment History</h4>

        <table class="table table-bordered mt-3">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Doctor</th>
                    <th>Date</th>
                    <th>Time</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $appointments->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= htmlspecialchars($row['doctor_name']); ?></td>
                    <td><?= $row['appointment_date']; ?></td>
                    <td><?= $row['appointment_time']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
