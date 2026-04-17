<?php
session_start();

/* ===========================
   PREVENT BACK BUTTON ACCESS
=========================== */
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

/* ===========================
   UNSET ALL SESSION VARIABLES
=========================== */
$_SESSION = [];

/* ===========================
   DELETE SESSION COOKIE
=========================== */
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

/* ===========================
   DESTROY SESSION
=========================== */
session_destroy();

/* ===========================
   REDIRECT TO LOGIN
=========================== */
header("Location: login.php");
exit();
?>
