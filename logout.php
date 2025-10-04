<?php
session_start();
session_destroy(); // destroy all session data
header("Location: student_login.php"); // redirect to student login page
exit();
?>
