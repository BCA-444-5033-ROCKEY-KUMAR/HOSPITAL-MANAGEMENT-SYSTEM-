<?php
session_start();
require_once("../config/db.php");

// Allow only Doctor
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor') {
    header("Location: ../login.php");
    exit();
}

$doctor_id = $_SESSION['user_id'];
$doctor_name = $_SESSION['user_name'];

/* ===========================
   VALID STATUS LIST
=========================== */
$allowed_status = ['approved', 'completed', 'cancelled'];

/* ===========================
   UPDATE STATUS
=========================== */
if (isset($_GET['status']) && isset($_GET['id'])) {

    $id = intval($_GET['id']);
    $status = $_GET['status'];

    if (in_array($status, $allowed_status)) {

        $stmt = $conn->prepare("UPDATE appointments SET status=? WHERE id=? AND doctor_id=?");
        $stmt->bind_param("sii", $status, $id, $doctor_id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: dashboard.php");
    exit();
}

/* ===========================
   FETCH APPOINTMENTS
=========================== */
$stmt = $conn->prepare("
    SELECT a.*, u.name AS patient_name
    FROM appointments a
    JOIN users u ON a.patient_id = u.id
    WHERE a.doctor_id = ?
    ORDER BY a.appointment_date DESC
");
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$result = $stmt->get_result();

/* ===========================
   STATISTICS
=========================== */
$stats = [
    'total' => 0,
    'pending' => 0,
    'approved' => 0,
    'completed' => 0
];

$stat_query = $conn->prepare("
    SELECT status, COUNT(*) as count 
    FROM appointments 
    WHERE doctor_id=? 
    GROUP BY status
");
$stat_query->bind_param("i", $doctor_id);
$stat_query->execute();
$stat_result = $stat_query->get_result();

while ($row = $stat_result->fetch_assoc()) {
    $stats[$row['status']] = $row['count'];
    $stats['total'] += $row['count'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Doctor Dashboard</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f7fa;
            margin: 0;
        }

        .header {
            background: #0077b6;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h3 {
            margin: 0;
        }

        .header a {
            color: white;
            text-decoration: none;
            background: red;
            padding: 6px 12px;
            border-radius: 4px;
        }

        .container {
            padding: 30px;
        }

        .cards {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            flex: 1;
            background: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .card h2 {
            margin: 0;
            color: #0077b6;
        }

        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        table th, table td {
            padding: 12px;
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
            font-size: 13px;
        }

        .approve { background: green; }
        .complete { background: blue; }
        .cancel { background: orange; }

        .status {
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="header">
    <h3>👨‍⚕️ Welcome Dr. <?php echo htmlspecialchars($doctor_name); ?></h3>
    <a href="../logout.php">Logout</a>
</div>

<div class="container">

    <!-- STATISTICS CARDS -->
    <div class="cards">
        <div class="card">
            <h2><?php echo $stats['total']; ?></h2>
            <p>Total Appointments</p>
        </div>
        <div class="card">
            <h2><?php echo $stats['pending'] ?? 0; ?></h2>
            <p>Pending</p>
        </div>
        <div class="card">
            <h2><?php echo $stats['approved'] ?? 0; ?></h2>
            <p>Approved</p>
        </div>
        <div class="card">
            <h2><?php echo $stats['completed'] ?? 0; ?></h2>
            <p>Completed</p>
        </div>
    </div>

    <!-- APPOINTMENT TABLE -->
    <h2>📅 My Appointments</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Patient</th>
            <th>Date</th>
            <th>Time</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['patient_name']); ?></td>
            <td><?php echo $row['appointment_date']; ?></td>
            <td><?php echo $row['appointment_time']; ?></td>
            <td class="status"><?php echo ucfirst($row['status']); ?></td>
            <td>
                <?php if ($row['status'] !== 'completed') { ?>
                    <a class="btn approve" href="?status=approved&id=<?php echo $row['id']; ?>">Approve</a>
                    <a class="btn complete" href="?status=completed&id=<?php echo $row['id']; ?>">Complete</a>
                    <a class="btn cancel" href="?status=cancelled&id=<?php echo $row['id']; ?>">Cancel</a>
                <?php } else { ?>
                    ✔ Done
                <?php } ?>
            </td>
        </tr>
        <?php } ?>

    </table>

</div>

</body>
</html>
