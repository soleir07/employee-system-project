<?php
session_start(); 
include 'conn.php';
// Fetch activations
$sql = "SELECT * FROM employeeactivations";
$result = $conn->query($sql);
?>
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
    <title>Employee Activations</title>
</head>
<body>
    <h2>Professor Activations</h2>
    <table border="1">
        <thead>
            <tr>
                <th>Id</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Department</th>
                <th>Sex</th>
                <th>Password</th>
                <th>Subject</th>
                <th>Class Days</th>
                <th>Class Time</th>
                <th>Class Location</th>
                <th>Photo</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row["id"]; ?></td>
                        <td><?= $row["fullName"]; ?></td>
                        <td><?= $row["email"]; ?></td>
                        <td><?= $row["department"]; ?></td>
                        <td><?= $row["sex"]; ?></td>
                         <!-- Only display a hashed placeholder for security instead of raw password -->
                        <td>** Hashed **</td>
                        <td><?= $row["subject"]; ?></td>
                        <td><?= $row["classDays"]; ?></td>
                        <td><?= $row["classTime"]; ?></td>
                        <td><?= $row["classLocation"]; ?></td>
                        <td><img src='{$row['photo']}' alt='Professor Photo' style='width:50px;height:50px;'></td>
                        <td><?= $row["status"]; ?></td>
                        <td>
                            <form method="POST" action="process_action.php">
                                <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                <button type="submit" name="action" value="approve" style="background-color: green; color: white;">Approve</button>
                                <button type="submit" name="action" value="reject" style="background-color: red; color: white;">Reject</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="9">No employees awaiting activation.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
<?php $conn->close(); ?>