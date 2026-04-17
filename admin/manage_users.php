<?php
session_start();

/* ===========================
   PROTECT PAGE (ADMIN ONLY)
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
   DELETE USER
=========================== */
if(isset($_GET['delete'])){

    $delete_id = intval($_GET['delete']);

    // Prevent admin deleting themselves
    if($delete_id == $_SESSION['user_id']){
        $_SESSION['error'] = "You cannot delete your own account!";
        header("Location: manage_users.php");
        exit();
    }

    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $delete_id);

    if($stmt->execute()){
        $_SESSION['success'] = "User deleted successfully!";
    } else {
        $_SESSION['error'] = "Failed to delete user!";
    }

    $stmt->close();
    header("Location: manage_users.php");
    exit();
}

/* ===========================
   FETCH USERS
=========================== */
$result = $conn->query("SELECT id, name, email, role, created_at FROM users ORDER BY id DESC");

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Users - Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body {
    background: #f4f6f9;
    font-family: 'Poppins', sans-serif;
}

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
}

.sidebar a:hover {
    background: rgba(255,255,255,0.2);
}

.main {
    margin-left: 240px;
    padding: 20px;
}

.table {
    background: white;
    border-radius: 10px;
    overflow: hidden;
}

.badge-role {
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 12px;
}
</style>
</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
    <h4>🏥 HMS Admin</h4>
    <a href="dashboard.php"><i class="fa fa-dashboard"></i> Dashboard</a>
    <a href="manage_users.php"><i class="fa fa-users"></i> Manage Users</a>
    <a href="../logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>
</div>

<!-- Main Content -->
<div class="main">

    <h3 class="mb-4">Manage Users</h3>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger">
            <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <?php if(isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Registered</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>

                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td>
                        <?php
                            $roleColor = match($row['role']){
                                'admin' => 'bg-danger',
                                'doctor' => 'bg-success',
                                'receptionist' => 'bg-warning text-dark',
                                'patient' => 'bg-primary',
                                default => 'bg-secondary'
                            };
                        ?>
                        <span class="badge <?php echo $roleColor; ?> badge-role">
                            <?php echo ucfirst($row['role']); ?>
                        </span>
                    </td>
                    <td><?php echo $row['created_at']; ?></td>
                    <td>
                        <?php if($row['id'] != $_SESSION['user_id']): ?>
                            <a href="manage_users.php?delete=<?php echo $row['id']; ?>" 
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Are you sure you want to delete this user?')">
                                <i class="fa fa-trash"></i> Delete
                            </a>
                        <?php else: ?>
                            <span class="text-muted">Current User</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>

            </tbody>
        </table>
    </div>

</div>

</body>
</html>
