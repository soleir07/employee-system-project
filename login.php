<?php
session_start();

// Database connection
$host = 'localhost';
$dbname = 'login_system';
$username = 'root'; // Replace with your database username
$password = '';     // Replace with your database password

$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $input_username = $_POST['username'];
    $input_password = $_POST['password'];
    $user_type = $_POST['type'];

    $sql = "SELECT * FROM users WHERE username='$input_username' AND user_type='$user_type'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Verify password
        if (password_verify($input_password, $user['password'])) {
            echo "Login successful!";
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_type'] = $user['user_type'];
        } else {
            echo "Invalid password!";
        }
    } else {
        echo "Invalid username or user type!";
    }
}

$conn->close();
?>