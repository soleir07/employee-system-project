<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="page.css">
    <link rel="icon" href="qr.png">
    <title>QR Attendance</title>
</head>
<body>
    <header>
        <div class="logo"><img src="qr.png" alt="QR Attendance Logo"><span>QR Attendance</span>
    </div>
    <nav>
        <ul>
        <li> <a href="employee_activations.php">Employee Activations</a></li>
        <li><a href="employee_details.php">Employee Details</a></li>
        <li> <a href="logs.html">Check Attendance</a></li>
        <li> <a href="logs_rec.php">Attendance Logs</a></li>
        <li> <a class="logout" href="home.html">Logout</a></li>
        </ul>
    </nav>
</header>
<main>
    <h1>Employee Attendance System</h1>
<?php
// Connect to the database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "qr_attendance_db";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch pending approvals
$sql = "SELECT * FROM approval_table WHERE status='Pending'";
$result = $conn->query($sql);

echo "<h1>Admin Approval Table</h1>";
echo "<table border='1'>
        <tr>
            <th>Full Name</th>
            <th>Employee ID</th>
            <th>Email</th>
            <th>Type</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>";
while ($row = $result->fetch_assoc()) {
echo "<tr>
    <td>{$row['fullName']}</td>
    <td>{$row['employeeId']}</td>
    <td>{$row['email']}</td>
    <td>{$row['employeeType']}</td>
    <td>{$row['status']}</td>
    <td>
        <a href='accept.php?id={$row['id']}' class='accept-btn'>Accept</a>
        <a href='reject.php?id={$row['id']}' class='reject-btn'>Reject</a>
    </td>
</tr>";
}
echo "</table>";

?>
</body>
</html>