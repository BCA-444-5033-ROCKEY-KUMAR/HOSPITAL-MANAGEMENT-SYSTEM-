<?php
session_start();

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
   REGISTER LOGIC
=========================== */
if(isset($_POST['register'])){

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if($password !== $confirm_password){
        $_SESSION['error'] = "Passwords do not match!";
        header("Location: register.php");
        exit();
    }

    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if($check->num_rows > 0){
        $_SESSION['error'] = "Email already registered!";
        $check->close();
        header("Location: register.php");
        exit();
    }
    $check->close();

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $hashed_password, $role);

    if($stmt->execute()){
        $_SESSION['success'] = "Registration successful! Please login.";
        $stmt->close();
        $conn->close();
        header("Location: login.php");
        exit();
    } else {
        $_SESSION['error'] = "Something went wrong!";
        $stmt->close();
        header("Location: register.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register - Hospital Management System</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    transition: background 0.6s ease;
    background: linear-gradient(270deg, rgba(13,110,253,0.8), rgba(0,0,0,0.8)),
                url('assets/images/smartworks-coworking-E7Tzh2TTS6c-unsplash.jpg') no-repeat center center/cover;
}

/* Animated card */
.register-card {
    background: rgba(255,255,255,0.15);
    padding: 45px 35px;
    border-radius: 20px;
    backdrop-filter: blur(18px);
    box-shadow: 0 0 50px rgba(0,0,0,0.4);
    width: 100%;
    max-width: 450px;
    color: white;
    animation: floatCard 4s ease-in-out infinite;
}

@keyframes floatCard {
    0%,100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

.form-control, .form-select {
    background: rgba(255,255,255,0.2);
    border: none;
    color: white;
    border-radius: 30px;
    padding: 12px 20px;
}

.form-control:focus, .form-select:focus {
    background: rgba(210, 202, 202, 0.52);
    box-shadow: none;
    color: white;
}

.btn-register {
    border-radius: 30px;
    padding: 12px;
    font-weight: 600;
    transition: 0.3s;
}

.btn-register:hover {
    transform: scale(1.05);
    box-shadow: 0 0 15px rgba(255,255,255,0.7);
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

<body id="pageBody">

<div class="register-card">
    <h3 class="text-center mb-4">🏥 Create Account</h3>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger text-center">
            <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <?php if(isset($_SESSION['success'])): ?>
        <div class="alert alert-success text-center">
            <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <form method="POST" onsubmit="return validateForm()">

        <div class="form-floating mb-3">
            <input type="text" name="name" class="form-control" placeholder="Full Name" required>
            <label>Full Name</label>
        </div>

        <div class="form-floating mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email" required>
            <label>Email Address</label>
        </div>

        <div class="form-floating mb-3" >
            <select name="role" id="roleSelect" class="form-select" required onchange="changeBackground()">
                <option value="">Select Role</option>
                <option value="admin">Admin</option>
                <option value="doctor">Doctor</option>
                <option value="receptionist">Receptionist</option>
                <option value="patient">Patient</option>
            </select>
            <label>Select Role</label>
        </div>

        <div class="form-floating mb-3 position-relative">
            <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
            <label>Password</label>
            <span class="toggle-password" onclick="togglePassword('password')">👁</span>
        </div>

        <div class="form-floating mb-3 position-relative">
            <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="Confirm Password" required>
            <label>Confirm Password</label>
            <span class="toggle-password" onclick="togglePassword('confirm_password')">👁</span>
        </div>

        <button type="submit" name="register" class="btn btn-primary w-100 btn-register">
            Register
        </button>
    </form>

    <div class="text-center mt-3">
        Already have an account? 
        <a href="login.php" class="text-white">Login</a><br>
        <a href="index.php" class="text-white">← Back to Home</a>
    </div>
</div>

<script>

function togglePassword(id){
    const input = document.getElementById(id);
    input.type = input.type === "password" ? "text" : "password";
}

function validateForm(){
    const pass = document.getElementById("password").value;
    const confirmPass = document.getElementById("confirm_password").value;
    if(pass !== confirmPass){
        alert("Passwords do not match!");
        return false;
    }
    return true;
}

/* ===========================
   ROLE BACKGROUND COLOR CHANGE
=========================== */
function changeBackground(){
    const role = document.getElementById("roleSelect").value;
    const body = document.getElementById("pageBody");

    switch(role){
        case "admin":
            body.style.background = "linear-gradient(135deg, #c2ecf4, #878180)";
            break;
        case "doctor":
            body.style.background = "linear-gradient(135deg, #36d1dc, #d977c0)";
            break;
        case "receptionist":
            body.style.background = "linear-gradient(135deg, #100f0f, #a195ec)";
            break;
        case "patient":
            body.style.background = "linear-gradient(135deg, #11998e, #c7e7d4)";
            break;
        default:
            body.style.background = "linear-gradient(135deg, #0d6efd, #000)";
    }
}

</script>

</body>
</html>
