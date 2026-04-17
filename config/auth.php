<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: ../login.php");
    exit();
}

/* ===========================
   ROLE VALIDATION
=========================== */

$current_folder = basename(dirname($_SERVER['PHP_SELF']));

if ($_SESSION['role'] !== $current_folder) {
    session_destroy();
    header("Location: ../login.php");
    exit();
}
?>
