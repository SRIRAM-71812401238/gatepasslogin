<?php
session_start();
include 'db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$student_name = $_SESSION['student_name'];
$message = "";

// Handle gatepass submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $reason = $_POST['reason'];
    $out_time = $_POST['out_time'];
    $in_time = $_POST['in_time'];

    $sql = "INSERT INTO GatepassRequests (student_id, reason, out_time, in_time) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "isss", $student_id, $reason, $out_time, $in_time);
    mysqli_stmt_execute($stmt);

    $message = "✅ Gatepass request submitted!";
}

// Fetch all requests
$sql = "SELECT * FROM GatepassRequests WHERE student_id=? ORDER BY request_id DESC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$requests = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <style>
body {
    font-family: Arial, sans-serif;
    margin: 40px;
    background-color: #f9f9f9;
}
h2, h3 {
    color: #333;
}
a.logout-btn {
    float: right;
    background: red;
    color: white;
    padding: 5px 10px;
    text-decoration: none;
    border-radius: 5px;
}
form {
    max-width: 600px;
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0px 0px 10px #aaa;
    margin-bottom: 30px;
}
input, textarea, button {
    width: 100%;
    padding: 10px;
    margin: 5px 0;
    border-radius: 5px;
    border: 1px solid #ccc;
}
button {
    background: #28a745;
    color: white;
    border: none;
    cursor: pointer;
}
button:hover {
    background: #218838;
}
table {
    width: 100%;
    border-collapse: collapse;
    background: white;
}
th, td {
    border: 1px solid #ccc;
    padding: 10px;
    text-align: left;
}
th {
    background-color: #007bff;
    color: white;
}
</style>

</head>
<body>
<h2>Welcome, <?php echo $student_name; ?></h2>

<h3>Apply for Gatepass</h3>
<form method="POST">
    <textarea name="reason" placeholder="Reason" required></textarea><br><br>
    <input type="datetime-local" name="out_time" required><br><br>
    <input type="datetime-local" name="in_time" required><br><br>
    <button type="submit">Submit Gatepass</button>
</form>
<div><?php echo $message; ?></div>

<h3>Your Gatepass Requests</h3>
<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Reason</th>
        <th>Out Time</th>
        <th>In Time</th>
        <th>Status</th>
        <th>Remarks</th>
    </tr>
    <?php foreach ($requests as $r) { ?>
    <tr>
        <td><?php echo $r['request_id']; ?></td>
        <td><?php echo $r['reason']; ?></td>
        <td><?php echo $r['out_time']; ?></td>
        <td><?php echo $r['in_time']; ?></td>
        <td><?php echo $r['status']; ?></td>
        <td><?php echo $r['remarks']; ?></td>
    </tr>
    <?php } ?>
</table>
</body>
</html>
