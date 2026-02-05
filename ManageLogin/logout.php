<?php
session_start();

// Unset all session variables
$_SESSION = [];

// Destroy the session completely
session_destroy();

// Redirect to homepage with message
header("Location: ../Home/homepage.php?logout=success");
exit;
?>
