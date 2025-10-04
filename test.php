<?php
include 'db.php';
echo "Trying DB connection...<br>";
if ($conn) {
    echo "Connected to database: " . mysqli_get_server_info($conn);
} else {
    echo "DB connection failed.";
}
?>
