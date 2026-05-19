<?php
// logout.php
session_start();

// Unset all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Redirect to login page
header("Location: Log_In_Page.php"); // Changed from Log_In_Page.html to .php
exit();
?>