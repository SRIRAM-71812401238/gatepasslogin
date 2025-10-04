<?php
session_start();
include 'db.php'; // include database connection

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // SQL query to check credentials
    $sql = "SELECT * FROM Students WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    // Check if query succeeded
    if (!$result) {
        die("SQL Error: " . mysqli_error($conn));
    }

    // Fetch student data
    $student = mysqli_fetch_assoc($result);

    if ($student) {
        // Login successful
        $_SESSION['student_id'] = $student['id'];
        $_SESSION['student_name'] = $student['name'];
        header("Location: student_dashboard.php");
        exit();
    } else {
        $message = "❌ Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        form {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(0,0,0,0.2);
            width: 350px;
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .message {
            color: red;
            text-align: center;
        }
    </style>
</head>
<body>
    <form method="POST">
        <h2>Student Login</h2>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
        <div class="message"><?php echo $message; ?></div>
    </form>
</body>
</html>
