<?php
session_start();
require_once("../config/db.php");

// Only Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Add Appointment
if (isset($_POST['add_appointment'])) {

    $patient_id = $_POST['patient_id'];
    $doctor_id = $_POST['doctor_id'];
    $date = $_POST['appointment_date'];
    $time = $_POST['appointment_time'];

    $stmt = $conn->prepare("INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $patient_id, $doctor_id, $date, $time);
    $stmt->execute();

    $success = "Appointment added successfully!";
}

// Update Status
if (isset($_GET['status']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $status = $_GET['status'];

    $stmt = $conn->prepare("UPDATE appointments SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();

    header("Location: appointments.php");
    exit();
}

// Delete Appointment
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    $stmt = $conn->prepare("DELETE FROM appointments WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: appointments.php");
    exit();
}

// Fetch Doctors & Patients
$doctors = $conn->query("SELECT id, name FROM users WHERE role='doctor'");
$patients = $conn->query("SELECT id, name FROM users WHERE role='patient'");

// Fetch Appointments
$appointments = $conn->query("
    SELECT a.*, 
           p.name AS patient_name, 
           d.name AS doctor_name
    FROM appointments a
    JOIN users p ON a.patient_id = p.id
    JOIN users d ON a.doctor_id = d.id
    ORDER BY a.appointment_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Appointments</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f7fa;
            margin: 0;
        }

        .container {
            padding: 30px;
        }

        h2 {
            color: #0077b6;
        }

        .form-box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .form-box select, 
        .form-box input {
            padding: 10px;
            margin: 8px 0;
            width: 100%;
        }

        .form-box button {
            background: #0077b6;
            color: white;
            padding: 10px;
            border: none;
            width: 100%;
            cursor: pointer;
        }

        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        table th, table td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }

        table th {
            background: #0077b6;
            color: white;
        }

        .btn {
            padding: 5px 8px;
            text-decoration: none;
            color: white;
            border-radius: 4px;
        }

        .approve { background: green; }
        .complete { background: blue; }
        .cancel { background: orange; }
        .delete { background: red; }

        .status {
            font-weight: bold;
        }

        .back-btn {
            display: inline-block;
            margin-bottom: 20px;
            background: #023e8a;
            color: white;
            padding: 8px 15px;
            text-decoration: none;
        }

        .success {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="container">

    <a href="dashboard.php" class="back-btn">⬅ Back to Dashboard</a>

    <h2>📅 Manage Appointments</h2>

    <?php if (isset($success)) { ?>
        <div class="success"><?php echo $success; ?></div>
    <?php } ?>

    <!-- Add Appointment -->
    <div class="form-box">
        <h3>Add New Appointment</h3>
        <form method="POST">

            <select name="patient_id" required>
                <option value="">Select Patient</option>
                <?php while ($p = $patients->fetch_assoc()) { ?>
                    <option value="<?php echo $p['id']; ?>">
                        <?php echo htmlspecialchars($p['name']); ?>
                    </option>
                <?php } ?>
            </select>

            <select name="doctor_id" required>
                <option value="">Select Doctor</option>
                <?php while ($d = $doctors->fetch_assoc()) { ?>
                    <option value="<?php echo $d['id']; ?>">
                        <?php echo htmlspecialchars($d['name']); ?>
                    </option>
                <?php } ?>
            </select>

            <input type="date" name="appointment_date" required>
            <input type="time" name="appointment_time" required>

            <button type="submit" name="add_appointment">Create Appointment</button>
        </form>
    </div>

    <!-- Appointments Table -->
    <table>
        <tr>
            <th>ID</th>
            <th>Patient</th>
            <th>Doctor</th>
            <th>Date</th>
            <th>Time</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>

        <?php while ($row = $appointments->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['patient_name']); ?></td>
            <td><?php echo htmlspecialchars($row['doctor_name']); ?></td>
            <td><?php echo $row['appointment_date']; ?></td>
            <td><?php echo $row['appointment_time']; ?></td>
            <td class="status"><?php echo ucfirst($row['status']); ?></td>
            <td>
                <a class="btn approve" href="?status=approved&id=<?php echo $row['id']; ?>">Approve</a>
                <a class="btn complete" href="?status=completed&id=<?php echo $row['id']; ?>">Complete</a>
                <a class="btn cancel" href="?status=cancelled&id=<?php echo $row['id']; ?>">Cancel</a>
                <a class="btn delete" href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this appointment?')">Delete</a>
            </td>
        </tr>
        <?php } ?>

    </table>

</div>

</body>
</html>
