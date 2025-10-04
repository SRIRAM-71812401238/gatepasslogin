<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$admin_name = $_SESSION['admin_name'];

// Handle approve/reject action
if (isset($_GET['action']) && isset($_GET['id'])) {
    $request_id = $_GET['id'];
    $action = $_GET['action'];
    $remarks = isset($_GET['remarks']) ? $_GET['remarks'] : '';

    $sql = "UPDATE GatepassRequests SET status=?, remarks=? WHERE request_id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssi", $action, $remarks, $request_id);
    mysqli_stmt_execute($stmt);
}

// Fetch all requests
$sql = "SELECT g.*, s.name, s.roll_no FROM GatepassRequests g JOIN Students s ON g.student_id = s.id ORDER BY g.request_id DESC";
$result = mysqli_query($conn, $sql);
$requests = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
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
<h2>Welcome, <?php echo $admin_name; ?></h2>

<h3>All Gatepass Requests</h3>
<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Student</th>
        <th>Roll No</th>
        <th>Reason</th>
        <th>Out Time</th>
        <th>In Time</th>
        <th>Status</th>
        <th>Remarks</th>
        <th>Action</th>
    </tr>
    <?php foreach ($requests as $r) { ?>
    <tr>
        <td><?php echo $r['request_id']; ?></td>
        <td><?php echo $r['name']; ?></td>
        <td><?php echo $r['roll_no']; ?></td>
        <td><?php echo $r['reason']; ?></td>
        <td><?php echo $r['out_time']; ?></td>
        <td><?php echo $r['in_time']; ?></td>
        <td><?php echo $r['status']; ?></td>
        <td><?php echo $r['remarks']; ?></td>
        <td>
            <a href="admin_dashboard.php?action=Approved&id=<?php echo $r['request_id']; ?>">Approve</a> |
            <a href="admin_dashboard.php?action=Rejected&id=<?php echo $r['request_id']; ?>">Reject</a>
        </td>
    </tr>
    <?php } ?>
</table>
</body>
</html>
