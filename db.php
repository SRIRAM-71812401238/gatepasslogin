<?php
$conn = mysqli_connect("localhost", "root", "", "gatepass");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
