<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Hospital Management System</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 0;
    overflow-x: hidden;
}

/* NAVBAR */
.navbar {
    transition: 0.4s;
}
.navbar.scrolled {
    background: rgba(0,0,0,0.85) !important;
    backdrop-filter: blur(10px);
}

/* HERO */
.hero {
    height: 100vh;
    background: linear-gradient(270deg, rgba(13,110,253,0.8), rgba(0,0,0,0.8)),
                url('assets/images/smartworks-coworking-E7Tzh2TTS6c-unsplash.jpg') no-repeat center center/cover;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: white;
    position: relative;
    animation: gradientMove 2s infinite alternate;
}

@keyframes gradientMove {
    0% {background-position: left;}
    100% {background-position: right;}
}

.hero h1 {
    font-size: 52px;
    font-weight: 700;
    animation: fadeDown 1.5s ease;
}

.hero p {
    font-size: 20px;
    margin: 20px 0;
    animation: fadeUp 1.8s ease;
}

@keyframes fadeDown {
    from {opacity:0; transform:translateY(-40px);}
    to {opacity:1; transform:translateY(0);}
}

@keyframes fadeUp {
    from {opacity:0; transform:translateY(40px);}
    to {opacity:1; transform:translateY(0);}
}

.glass-box {
    background: rgba(255,255,255,0.1);
    padding: 50px;
    border-radius: 20px;
    backdrop-filter: blur(2px);
    box-shadow: 0 0 30px rgba(0,0,0,0.3);
}

.btn-custom {
    padding: 12px 30px;
    border-radius: 30px;
    transition: 0.3s;
}

.btn-custom:hover {
    transform: scale(1.1);
}

/* FEATURES */
.features {
    padding: 100px 0;
}

.feature-card {
    padding: 35px;
    border-radius: 20px;
    transition: 0.4s;
    background: white;
    box-shadow: 0 5px 25px rgba(0,0,0,0.1);
    opacity: 0;
    transform: translateY(50px);
}

.feature-card.show {
    opacity: 1;
    transform: translateY(0);
}

.feature-card:hover {
    transform: translateY(-15px);
    box-shadow: 0 15px 35px rgba(13,110,253,0.3);
}

/* STATS */
.stats {
    background: #0d6efd;
    color: white;
    padding: 80px 0;
}

.counter {
    font-size: 40px;
    font-weight: bold;
}

/* FOOTER */
footer {
    background: #111;
    color: white;
    padding: 20px;
    text-align: center;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
<div class="container">
<a class="navbar-brand fw-bold" href="#">🏥 HMS</a>
<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navmenu">
<span class="navbar-toggler-icon"></span>
</button>
<div class="collapse navbar-collapse" id="navmenu">
<ul class="navbar-nav ms-auto">
<li class="nav-item"><a href="#features" class="nav-link">Features</a></li>
<li class="nav-item"><a href="login.php" class="nav-link">Login</a></li>
<li class="nav-item">
<a href="register.php" class="btn btn-light text-primary ms-2 btn-sm">Register</a>
</li>
</ul>
</div>
</div>
</nav>

<!-- HERO -->
<section class="hero">
<div class="glass-box">
<h1>Hospital Management System</h1>
<p>Smart • Secure • Modern Healthcare Automation</p>
<a href="login.php" class="btn btn-primary btn-custom me-3">Get Started</a>
<a href="#features" class="btn btn-outline-light btn-custom">Learn More</a>
</div>
</section>

<!-- FEATURES -->
<section class="features text-center" id="features">
<div class="container">
<h2 class="fw-bold mb-5">System Features</h2>
<div class="row g-4">
<div class="col-md-4">
<div class="feature-card">
<h4>👨‍⚕ Doctor Management</h4>
<p>Manage doctor profiles, specialization & schedules efficiently.</p>
</div>
</div>
<div class="col-md-4">
<div class="feature-card">
<h4>📅 Appointment Booking</h4>
<p>Real-time appointment scheduling & tracking system.</p>
</div>
</div>
<div class="col-md-4">
<div class="feature-card">
<h4>💳 Billing System</h4>
<p>Automated invoice generation and payment management.</p>
</div>
</div>
</div>
</div>
</section>

<!-- STATS -->
<section class="stats text-center">
<div class="container">
<div class="row">
<div class="col-md-4">
<div class="counter" data-target="120">0</div>
<p>Doctors</p>
</div>
<div class="col-md-4">
<div class="counter" data-target="5000">0</div>
<p>Patients</p>
</div>
<div class="col-md-4">
<div class="counter" data-target="3500">0</div>
<p>Appointments</p>
</div>
</div>
</div>
</section>

<!-- FOOTER -->
<footer>
© <?php echo date("Y"); ?> Hospital Management System | Rockey Kumar©
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Navbar scroll effect
window.addEventListener("scroll", function(){
document.querySelector(".navbar").classList.toggle("scrolled", window.scrollY > 50);
});

// Reveal animation
const cards = document.querySelectorAll(".feature-card");
window.addEventListener("scroll", () => {
cards.forEach(card => {
const position = card.getBoundingClientRect().top;
if(position < window.innerHeight - 100){
card.classList.add("show");
}
});
});

// Counter Animation
const counters = document.querySelectorAll(".counter");
const speed = 200;

counters.forEach(counter => {
const updateCount = () => {
const target = +counter.getAttribute("data-target");
const count = +counter.innerText;
const increment = target / speed;

if(count < target){
counter.innerText = Math.ceil(count + increment);
setTimeout(updateCount, 20);
}else{
counter.innerText = target;
}
};
updateCount();
});
</script>

</body>
</html>
