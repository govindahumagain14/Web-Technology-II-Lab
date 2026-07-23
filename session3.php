<!--Destroying Sessions-->
<?php
session_start();
unset($_SESSION['username']); // Remove specific session variable
// Unset all session variables
//session_unset();
session_destroy(); // Destroy the session
?>