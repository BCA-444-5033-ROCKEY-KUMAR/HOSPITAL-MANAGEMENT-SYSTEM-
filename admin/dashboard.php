<?php
session_start();

/* ===========================
   PROTECT PAGE
=========================== */
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../login.php");
    exit();
}

/* ===========================
   DATABASE CONNECTION (3307)
=========================== */
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "hospital_db";
$port = 3307;

$conn = new mysqli($host, $user, $pass, $dbname, $port);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

/* ===========================
   FETCH COUNTS
=========================== */

// Total Users
$users = $conn->query("SELECT COUNT(*) as total FROM users");
$totalUsers = $users->fetch_assoc()['total'];

// Doctors
$doctors = $conn->query("SELECT COUNT(*) as total FROM users WHERE role='doctor'");
$totalDoctors = $doctors->fetch_assoc()['total'];

// Patients
$patients = $conn->query("SELECT COUNT(*) as total FROM users WHERE role='patient'");
$totalPatients = $patients->fetch_assoc()['total'];

// Receptionists
$receptionists = $conn->query("SELECT COUNT(*) as total FROM users WHERE role='receptionist'");
$totalReceptionists = $receptionists->fetch_assoc()['total'];

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard - HMS</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body {
    background: #f4f6f9;
    font-family: 'Poppins', sans-serif;
}

/* Sidebar */
.sidebar {
    height: 100vh;
    width: 240px;
    position: fixed;
    background: linear-gradient(180deg, #0d6efd, #001f3f);
    color: white;
    padding-top: 20px;
}

.sidebar h4 {
    text-align: center;
    margin-bottom: 30px;
}

.sidebar a {
    display: block;
    padding: 12px 20px;
    color: white;
    text-decoration: none;
    transition: 0.3s;
}

.sidebar a:hover {
    background: rgba(255,255,255,0.2);
}

/* Main content */
.main {
    margin-left: 240px;
    padding: 20px;
}

.card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-5px);
}

.card i {
    font-size: 30px;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}
</style>
</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
    <h4>🏥 HMS Admin</h4>
    <a href="#"><i class="fa fa-dashboard"></i> Dashboard</a>
    <a href="manage_users.php"><i class="fa fa-users"></i> Manage Users</a>
    <a href="doctors.php"><i class="fa fa-user-md"></i> Doctors</a>
    <a href="patients.php"><i class="fa fa-procedures"></i> Patients</a>
    <a href="receptionists.php"><i class="fa fa-user-tie"></i> Receptionists</a>
    <a href="appointments.php"><i class="fa fa-calendar-check"></i> Appointments</a>
    <a href="../logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>
</div>

<!-- Main Content -->
<div class="main">

    <div class="topbar">
        <h3>Welcome, <?php echo $_SESSION['user_name']; ?> 👋</h3>
        <span class="badge bg-primary">Admin</span>
    </div>

    <div class="row g-4">

        <div class="col-md-3">
            <div class="card p-4 text-center bg-primary text-white">
                <i class="fa fa-users mb-2"></i>
                <h4><?php echo $totalUsers; ?></h4>
                <p>Total Users</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-4 text-center bg-success text-white">
                <i class="fa fa-user-md mb-2"></i>
                <h4><?php echo $totalDoctors; ?></h4>
                <p>Doctors</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-4 text-center bg-warning text-dark">
                <i class="fa fa-procedures mb-2"></i>
                <h4><?php echo $totalPatients; ?></h4>
                <p>Patients</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-4 text-center bg-danger text-white">
                <i class="fa fa-user-tie mb-2"></i>
                <h4><?php echo $totalReceptionists; ?></h4>
                <p>Receptionists</p>
            </div>
        </div>

    </div>

</div>

</body>
</html>
