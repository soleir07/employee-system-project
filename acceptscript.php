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

// Accept application
$id = $_GET['id'];
$sql = "SELECT * FROM approval_table WHERE id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

$fullName = $row['fullName'];
$employeeId = $row['employeeId'];
$email = $row['email'];
$employeeType = $row['employeeType'];
$photo = $row['photo'];

// Generate QR code
$qrCodeData = "Employee: $fullName | ID: $employeeId";
$qrCode = "qr_codes/$employeeId.png";
QRcode::png($qrCodeData, $qrCode); // Requires PHP QR Code library

// Move data to employee_details table
$sqlInsert = "INSERT INTO employee_details (fullName, employeeId, email, employeeType, photo, qrCode, status)
              VALUES ('$fullName', '$employeeId', '$email', '$employeeType', '$photo', '$qrCode', 'Active')";
$conn->query($sqlInsert);

// Update status in approval_table
$sqlUpdate = "UPDATE approval_table SET status='Accepted' WHERE id=$id";
$conn->query($sqlUpdate);

echo "<h2>Application accepted and employee added to active list!</h2>";
$conn->close();
?>