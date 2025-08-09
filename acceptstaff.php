<?php
$conn = new mysqli("localhost", "root", "", "qr_attendance_db");

$id = $_GET['id'];
$sql = "SELECT * FROM approvalstaff WHERE id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

$fullName = $row['fullName'];
$employeeId = $row['employeeId'];
$email = $row['email'];
$photo = $row['photo'];

$qrCodeData = "Employee: $fullName | ID: $employeeId";
$qrCode = "qr_codes/$employeeId.png";
QRcode::png($qrCodeData, $qrCode);

$sqlInsert = "INSERT INTO employee_details (fullName, employeeId, email, employeeType, photo, qrCode, status)
              VALUES ('$fullName', '$employeeId', '$email', 'Staff', '$photo', '$qrCode', 'Active')";
$conn->query($sqlInsert);

$sqlUpdate = "UPDATE approvalstaff SET status='Accepted' WHERE id=$id";
$conn->query($sqlUpdate);

echo "<h2>Staff application accepted!</h2>";
$conn->close();
?>