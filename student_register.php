<?php
include 'db.php';
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $roll_no = $_POST['roll_no'];
    $email = $_POST['email'];
    $password = 'Student@123'; // default password

    $sql = "INSERT INTO Students (name, roll_no, email, password) VALUES ('$name', '$roll_no', '$email', '$password')";
    if (mysqli_query($conn, $sql)) {
        $message = "✅ Registration successful! Use Student@123 to login.";
    } else {
        $message = "❌ Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
</head>
<body>
<h2>Student Registration</h2>
<form method="POST">
    <input type="text" name="name" placeholder="Name" required><br><br>
    <input type="text" name="roll_no" placeholder="Roll No" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <button type="submit">Register</button>
</form>
<div><?php echo $message; ?></div>
</body>
</html>
