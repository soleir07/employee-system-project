<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="page.css">
    <link rel="icon" href="qr.png">
    <title>QR Attendance</title>
</head>
<body>
    <header>
        <div class="logo">
            <img src="qr.png" alt="QR Attendance Logo">
            <span>QR Attendance</span>
        </div>
        <nav>
            <ul>
                <li><a href="admin_page.html">Home</a></li>
                <li class="dropdown">
                    <a href="#">Employee Activations</a>
                    <div class="dropdown-content">
                        <a href="approvalprof.php">Professor</a>
                        <a href="approvalstaff.php">Staff</a>
                    </div>
                </li>
                <li> <a href="employee_details.html">Employee Details</a></li>
                <li> <a href="logs.html">Check Attendance</a></li>
                <li> <a href="logs_rec.html">Attendance Logs</a></li>
               <li> <a class="logout" href="home.html">Logout</a></li>

            </ul>
        </nav>
    </header>
    <main>

    <h1>Employee Attendance System</h1>
    <?php
$conn = new mysqli("localhost", "root", "", "qr_attendance_db");

$sql = "SELECT * FROM approval_professors WHERE status='Pending'";
$result = $conn->query($sql);

echo "<h1>Professor Approval Table</h1>";
echo "<table border='1'>
        <tr>
            <th>Full Name</th>
            <th>Employee ID</th>
            <th>Email</th>
            <th>Department</th>
            <th>Position</th>
            <th>Actions</th>
        </tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['fullName']}</td>
            <td>{$row['employeeId']}</td>
            <td>{$row['email']}</td>
            <td>{$row['department']}</td>
            <td>{$row['academicPosition']}</td>
            <td>
                <a href='accept_professor.php?id={$row['id']}'
                 style='color: white; background-color: blue; padding: 5px 10px; text-decoration: none; border-radius: 5px;' class='accept-btn'>Accept</a>
                <a href='reject_professor.php?id={$row['id']}'
                  style='color: white; background-color: red; padding: 5px 10px; text-decoration: none; border-radius: 5px; margin-left: 5px;' class='reject-btn'>Reject</a>
            </td>
         </tr>";
}
echo "</table>";
$conn->close();
?>
<footer class="footer">
        <p>&copy; 2025 QR Attendance | All rights reserved.</p>
    </footer>
    </main>
</body>
</html>