<?php
// logout.php - ends the session and returns to the login page.
session_start();

// Clear the session data, then destroy the session itself.
$_SESSION = [];
session_destroy();

header('Location: login.php');
exit();
