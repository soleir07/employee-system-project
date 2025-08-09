<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "qr_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch activations
$sql = "SELECT * FROM employee_activations";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Employee Activations</title>
</head>
<body>
    <h2>Employee Activations</h2>
    <table border="1">
        <thead>
            <tr>
                <th>Id</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Department</th>
                <th>Designation</th>
                <th>Gender</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row["id"]; ?></td>
                        <td><?= $row["name"]; ?></td>
                        <td><?= $row["email"]; ?></td>
                        <td><?= $row["phone"]; ?></td>
                        <td><?= $row["department"]; ?></td>
                        <td><?= $row["designation"]; ?></td>
                        <td><?= $row["gender"]; ?></td>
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