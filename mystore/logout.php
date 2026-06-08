<?php
session_start();

// Session ko mukammal khatam karne ke liye
$_SESSION = array();

if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time()-42000, '/');
}

session_destroy();

// Logout ke baad seedha login page par wapas bhej dega
header("Location: login.php");
exit;