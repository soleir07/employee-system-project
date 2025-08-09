<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "qr_attendance_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullName = $_POST['fullName'];
    $employeeId = $_POST['employeeId'];
    $email = $_POST['email'];
    $employeeType = $_POST['employeeType'];
    $photo = $_FILES['photo']['name'];
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($photo);
    move_uploaded_file($_FILES['photo']['tmp_name'], $target_file);

    if ($employeeType === 'Professor') {
        // Professor-specific fields
        $department = $_POST['department'];
        $academicPosition = $_POST['academicPosition'];
        $subject = $_POST['subject'];
        $days = $_POST['days'];
        $time = $_POST['time'];
        $location = $_POST['location'];

        $sql = "INSERT INTO approval_professors (fullName, employeeId, email, department, academicPosition, subject, days, time, location, photo, status)
                VALUES ('$fullName', '$employeeId', '$email', '$department', '$academicPosition', '$subject', '$days', '$time', '$location', '$target_file', 'Pending')";
    } elseif ($employeeType === 'Staff') {
        // Staff-specific fields
        $jobTitle = $_POST['jobTitle'];
        $officeLocation = $_POST['officeLocation'];
        $workShift = $_POST['workShift'];

        $sql = "INSERT INTO approval_staff (fullName, employeeId, email, jobTitle, officeLocation, workShift, photo, status)
                VALUES ('$fullName', '$employeeId', '$email', '$jobTitle', '$officeLocation', '$workShift', '$target_file', 'Pending')";
    }

    if ($conn->query($sql) === TRUE) {
        echo "<h2>Registration submitted successfully. Awaiting admin approval.</h2>";
        // Redirect to activations page
        header("Location: admin_page.html");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
$conn->close();
?>