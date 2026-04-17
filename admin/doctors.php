<?php
session_start();
require_once("../config/db.php");

// Allow only Admin
// if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
//     header("Location: ../login.php");
//     exit();
// }

// Add Doctor
if (isset($_POST['add_doctor'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $specialization = trim($_POST['specialization']);
    $phone = trim($_POST['phone']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = "doctor";

    // Check if email exists
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $error = "Doctor with this email already exists!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role, specialization, phone) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $name, $email, $password, $role, $specialization, $phone);
        $stmt->execute();
        $success = "Doctor added successfully!";
    }
}

// Delete Doctor
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role='doctor'");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: doctors.php");
    exit();
}

// Fetch Doctors
$doctors = $conn->query("SELECT * FROM users WHERE role='doctor'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Doctors</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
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
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        table th {
            background: #0077b6;
            color: white;
        }

        .delete-btn {
            background: red;
            color: white;
            padding: 6px 10px;
            text-decoration: none;
        }

        .message {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        .success {
            background: #d4edda;
            color: #155724;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
        }

        .back-btn {
            display: inline-block;
            margin-bottom: 20px;
            background: #023e8a;
            color: white;
            padding: 8px 15px;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="container">

    <a href="dashboard.php" class="back-btn">⬅ Back to Dashboard</a>

    <h2>👨‍⚕️ Manage Doctors</h2>

    <?php if (isset($success)) { ?>
        <div class="message success"><?php echo $success; ?></div>
    <?php } ?>

    <?php if (isset($error)) { ?>
        <div class="message error"><?php echo $error; ?></div>
    <?php } ?>

    <!-- Add Doctor Form -->
    <div class="form-box">
        <h3>Add New Doctor</h3>
        <form method="POST">
            <input type="text" name="name" placeholder="Doctor Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="specialization" placeholder="Specialization" required>
            <input type="text" name="phone" placeholder="Phone Number" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="add_doctor">Add Doctor</button>
        </form>
    </div>

    <!-- Doctors Table -->
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Specialization</th>
            <th>Phone</th>
            <th>Action</th>
        </tr>

        <?php while ($row = $doctors->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['specialization']); ?></td>
            <td><?php echo htmlspecialchars($row['phone']); ?></td>
            <td>
                <a href="doctors.php?delete=<?php echo $row['id']; ?>" 
                   class="delete-btn"
                   onclick="return confirm('Are you sure to delete this doctor?')">
                   Delete
                </a>
            </td>
        </tr>
        <?php } ?>

    </table>

</div>

</body>
</html>
