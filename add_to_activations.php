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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize inputs
    $fullname = $conn->real_escape_string($_POST["fullName"]);
    $email = $conn->real_escape_string($_POST["email"]);
    $department = $conn->real_escape_string($_POST["department"]);
    $sex = $conn->real_escape_string($_POST["sex"]);
    $password = $conn->real_escape_string($_POST["password"]);
    $subject = $conn->real_escape_string($_POST["subject"]);
    $days = $conn->real_escape_string($_POST["days"]);
    $time = $conn->real_escape_string($_POST["time"]);
    $location = $conn->real_escape_string($_POST["location"]);
    $status = 'Waiting'; // Default status

    // File handling for photo upload
    $photoPath = null;
    if (isset($_FILES["photo"]) && $_FILES["photo"]["error"] == 0) {
        $photo = $_FILES["photo"];
        $photoName = $photo["name"];
        $photoTmp = $photo["tmp_name"];
        $photoPath = "uploads/" . basename($photoName);

        if (move_uploaded_file($photoTmp, $photoPath)) {
            $photoPath = $conn->real_escape_string($photoPath);
        } else {
            die("Photo upload failed.");
        }
    }

    // Insert into activations table
    $sql = "INSERT INTO employeeactivations( fullName,department, email,sex,subject, classDays, classTime, classLocation, photo, status)
            VALUES ('$fullname','$department', '$email', '$sex', '$subject', '$days', '$time', '$location', '$photoPath', '$status')";

    if ($conn->query($sql) === TRUE) {
        echo "Employee registered successfully!";
        // Redirect to activations page
        header("Location: employee_activations.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>