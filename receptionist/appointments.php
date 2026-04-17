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
// ADD APPOINTMENT
// ==========================
if (isset($_POST['add_appointment'])) {

    $patient_id = intval($_POST['patient_id']);
    $doctor_id = intval($_POST['doctor_id']);
    $date = $_POST['appointment_date'];
    $time = $_POST['appointment_time'];

    if (!empty($patient_id) && !empty($doctor_id) && !empty($date) && !empty($time)) {

        $stmt = $conn->prepare("INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $patient_id, $doctor_id, $date, $time);
        $stmt->execute();
        $stmt->close();

        header("Location: appointments.php");
        exit();
    }
}

// ==========================
// DELETE APPOINTMENT
// ==========================
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM appointments WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: appointments.php");
    exit();
}

// ==========================
// FETCH DATA
// ==========================

// Patients
$patients = $conn->query("SELECT id, name FROM users WHERE role='patient'");

// Doctors
$doctors = $conn->query("SELECT id, name FROM users WHERE role='doctor'");

// Appointments List
$appointments = $conn->query("
    SELECT a.*, 
           p.name AS patient_name, 
           d.name AS doctor_name
    FROM appointments a
    JOIN users p ON a.patient_id = p.id
    JOIN users d ON a.doctor_id = d.id
    ORDER BY appointment_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Appointments</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(135deg, #0d6efd, #6610f2);
    font-family: 'Poppins', sans-serif;
    color: white;
}

.container-box {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(10px);
    padding: 30px;
    border-radius: 20px;
    margin-top: 40px;
}

.table {
    background: white;
    color: black;
    border-radius: 10px;
    overflow: hidden;
}

.btn-custom {
    border-radius: 20px;
    padding: 6px 18px;
}
</style>
</head>
<body>

<div class="container mt-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center">
        <h2>📅 Manage Appointments</h2>
        <a href="dashboard.php" class="btn btn-light btn-custom">
            ← Back to Dashboard
        </a>
    </div>

    <div class="container-box mt-4">

        <!-- Add Button -->
        <div class="d-flex justify-content-end mb-3">
            <button class="btn btn-success btn-custom" data-bs-toggle="modal" data-bs-target="#addModal">
                + Add Appointment
            </button>
        </div>

        <!-- Appointments Table -->
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Patient</th>
                    <th>Doctor</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $appointments->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= htmlspecialchars($row['patient_name']); ?></td>
                    <td><?= htmlspecialchars($row['doctor_name']); ?></td>
                    <td><?= $row['appointment_date']; ?></td>
                    <td><?= $row['appointment_time']; ?></td>
                    <td>
                        <a href="?delete=<?= $row['id']; ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Delete this appointment?')">
                           Delete
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

    </div>
</div>

<!-- Add Appointment Modal -->
<div class="modal fade" id="addModal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Appointment</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST">
      <div class="modal-body">

            <div class="mb-3">
                <label>Patient</label>
                <select name="patient_id" class="form-control" required>
                    <option value="">Select Patient</option>
                    <?php while($p = $patients->fetch_assoc()): ?>
                        <option value="<?= $p['id']; ?>">
                            <?= htmlspecialchars($p['name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label>Doctor</label>
                <select name="doctor_id" class="form-control" required>
                    <option value="">Select Doctor</option>
                    <?php while($d = $doctors->fetch_assoc()): ?>
                        <option value="<?= $d['id']; ?>">
                            <?= htmlspecialchars($d['name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label>Date</label>
                <input type="date" name="appointment_date" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Time</label>
                <input type="time" name="appointment_time" class="form-control" required>
            </div>

      </div>
      <div class="modal-footer">
        <button type="submit" name="add_appointment" class="btn btn-primary">
            Book Appointment
        </button>
      </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
