<?php
session_start();

/* ===========================
   DATABASE CONNECTION (PORT 3307)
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
   LOGIN PROCESS
=========================== */
if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $_SESSION['error'] = "All fields are required!";
        header("Location: login.php");
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Invalid email format!";
        header("Location: login.php");
        exit();
    }

    $stmt = $conn->prepare("SELECT id, name, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            session_regenerate_id(true);

            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role']      = strtolower(trim($user['role']));

            $role = $_SESSION['role'];

            $stmt->close();
            $conn->close();

            /* ===========================
               ROLE BASED REDIRECT
            =========================== */
            if ($role === "admin") {
                header("Location: admin/dashboard.php");
            } 
            elseif ($role === "doctor") {
                header("Location: doctor/dashboard.php");
            } 
            elseif ($role === "receptionist") {
                header("Location: receptionist/dashboard.php");
            } 
            elseif ($role === "patient") {
                header("Location: patient/dashboard.php");
            } 
            else {
                session_destroy();
                header("Location: login.php");
            }

            exit();
        } else {
            $_SESSION['error'] = "Incorrect password!";
        }

    } else {
        $_SESSION['error'] = "No account found with this email!";
    }

    $stmt->close();
    $conn->close();
    header("Location: login.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login - Hospital Management System</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(270deg, rgba(13,110,253,0.8), rgba(0,0,0,0.8)),
                url('assets/images/smartworks-coworking-E7Tzh2TTS6c-unsplash.jpg') no-repeat center center/cover;
}

.login-card {
    background: rgba(255,255,255,0.12);
    padding: 50px 40px;
    border-radius: 20px;
    backdrop-filter: blur(15px);
    box-shadow: 0 0 40px rgba(0,0,0,0.3);
    width: 100%;
    max-width: 400px;
    color: white;
}

.form-control {
    background: rgba(255,255,255,0.15);
    border: none;
    color: white;
    border-radius: 30px;
    padding: 12px 20px;
}

.form-control:focus {
    background: rgba(255,255,255,0.25);
    box-shadow: none;
    color: white;
}

.btn-login {
    border-radius: 30px;
    padding: 10px;
    font-weight: 500;
}

.toggle-password {
    position: absolute;
    right: 20px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    color: white;
}
</style>
</head>

<body>

<div class="login-card">
    <h3 class="text-center mb-4">🏥 HMS Login</h3>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger text-center">
            <?php 
                echo $_SESSION['error']; 
                unset($_SESSION['error']);
            ?>
        </div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">

        <div class="form-floating mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email" required>
            <label>Email Address</label>
        </div>

        <div class="form-floating mb-3 position-relative">
            <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
            <label>Password</label>
            <span class="toggle-password" onclick="togglePassword()">👁</span>
        </div>

        <button type="submit" name="login" class="btn btn-primary w-100 btn-login">
            Login
        </button>
    </form>

    <div class="text-center mt-3">
        Don't have an account? 
        <a href="register.php" class="text-white">Register</a><br>
        <a href="index.php" class="text-white">← Back to Home</a>
    </div>
</div>

<script>
function togglePassword(){
    const pass = document.getElementById("password");
    pass.type = pass.type === "password" ? "text" : "password";
}
</script>

</body>
</html>
