<?php
session_start();
require_once("../config/db.php");

// ==========================
// ACCESS CONTROL
// ==========================
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'receptionist') {
    header("Location: ../login.php");
    exit();
}

// ==========================
// FETCH DASHBOARD DATA
// ==========================
$patientsQuery = $conn->query("SELECT COUNT(*) AS total FROM users WHERE LOWER(role)='patient'");
$patients = $patientsQuery ? $patientsQuery->fetch_assoc()['total'] : 0;

$appointmentsQuery = $conn->query("SELECT COUNT(*) AS total FROM appointments");
$appointments = $appointmentsQuery ? $appointmentsQuery->fetch_assoc()['total'] : 0;

$today = date("Y-m-d");
$todayQuery = $conn->query("SELECT COUNT(*) AS total FROM appointments WHERE appointment_date='$today'");
$todayAppointments = $todayQuery ? $todayQuery->fetch_assoc()['total'] : 0;

$userName = $_SESSION['user_name'] ?? 'Receptionist';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Receptionist Dashboard - HMS</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    min-height: 100vh;
    background: linear-gradient(135deg, #0d6efd, #6610f2);
    display: flex;
}

/* Sidebar */
.sidebar {
    width: 250px;
    background: rgba(0,0,0,0.8);
    color: white;
    padding-top: 30px;
    position: fixed;
    height: 100vh;
}

.sidebar h2 {
    text-align: center;
    margin-bottom: 40px;
    font-weight: 600;
}

.sidebar a {
    display: block;
    color: white;
    padding: 15px 25px;
    text-decoration: none;
    transition: 0.3s;
}

.sidebar a:hover {
    background: rgba(255,255,255,0.1);
    padding-left: 35px;
}

/* Main Content */
.main-content {
    margin-left: 250px;
    padding: 40px;
    width: 100%;
    color: white;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logout-btn {
    background: #dc3545;
    border: none;
    padding: 8px 18px;
    border-radius: 30px;
    color: white;
    text-decoration: none;
    transition: 0.3s;
}

.logout-btn:hover {
    background: #bb2d3b;
}

/* Cards */
.dashboard-cards {
    margin-top: 40px;
}

.card-custom {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 30px;
    text-align: center;
    color: white;
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    transition: 0.3s;
}

.card-custom:hover {
    transform: translateY(-5px);
}

.card-custom h3 {
    font-size: 40px;
    font-weight: 700;
}

.card-custom p {
    font-size: 18px;
    margin-top: 10px;
}

/* Responsive */
@media(max-width: 768px){
    .sidebar {
        width: 200px;
    }
    .main-content {
        margin-left: 200px;
    }
}
</style>
</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>🏥 Reception</h2>
    <a href="dashboard.php">📊 Dashboard</a>
    <a href="manage_patients.php">👤 Manage Patients</a>
    <a href="appointments.php">📅 Appointments</a>
    <a href="../logout.php">🚪 Logout</a>
</div>

<!-- Main Content -->
<div class="main-content">

    <div class="header">
        <h2>Welcome, <?= htmlspecialchars($userName); ?> 👋</h2>
        <a href="../logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="row dashboard-cards g-4">

        <div class="col-md-4">
            <div class="card-custom">
                <h3><?= $patients; ?></h3>
                <p>Total Patients</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-custom">
                <h3><?= $appointments; ?></h3>
                <p>Total Appointments</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-custom">
                <h3><?= $todayAppointments; ?></h3>
                <p>Today's Appointments</p>
            </div>
        </div>

    </div>

</div>

</body>
</html>
