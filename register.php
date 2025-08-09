<?php
// Database configuration
$servername = "localhost";
$username = "root"; // Replace with your database username
$password = ""; // Replace with your database password
$dbname = "qr_db"; // Replace with your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize inputs
    $department = $conn->real_escape_string($_POST["department"]);
    $designation = $conn->real_escape_string($_POST["designation"]);
    $name = $conn->real_escape_string($_POST["name"]);
    $email = $conn->real_escape_string($_POST["email"]);
    $phone = $conn->real_escape_string($_POST["phone"]);
    $password = password_hash($conn->real_escape_string($_POST["password"]), PASSWORD_BCRYPT);
    $gender = $conn->real_escape_string($_POST["gender"]);

    // File upload handling
    if (isset($_FILES["photo"])) {
        $photo = $_FILES["photo"];
        $photoName = $photo["name"];
        $photoTmp = $photo["tmp_name"];
        $photoPath = "uploads/" . basename($photoName);

        if (move_uploaded_file($photoTmp, $photoPath)) {
            $photoPath = $conn->real_escape_string($photoPath);
        } else {
            die("Failed to upload photo.");
        }
    }

    // Insert into database
    $sql = "INSERT INTO employees (department, designation, name, email, phone, password, gender, photo)
            VALUES ('$department', '$designation', '$name', '$email', '$phone', '$password', '$gender', '$photoPath')";

    if ($conn->query($sql) === TRUE) {
        echo "New employee registered successfully.";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Close connection
$conn->close();
?>