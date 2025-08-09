<?php
include 'connection.php';
include 'libraries/phpqrcode.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = $_POST["id"];
    $action = $_POST["action"];

    if ($action === "approve") {
        // Generate a unique ID for the employee
        $uniqueID = 'EMP' . str_pad($id, 3, '0', STR_PAD_LEFT);

        // Fetch employee details
    $stmt = $conn->prepare("SELECT fullName , department FROM employee_activations WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $employee = $result->fetch_assoc();

    if (!$employee) {
        die("Error: No employee found with ID $id.");
}

 // Extract employee details
        $fullname = isset($employee['fullName']) ? $employee['fullName'] : "Unknown Name";
        $department = isset($employee['department']) ? $employee['department'] : "Unknown Department";

        // Combine employee information for QR code content
        $qrContent = "Unique ID: $uniqueID \nName: ". $fullname . "\nDepartment: " . $department;

        // Generate QR code and save as an image file
        $qrDir = "qrcodes/";
        if (!is_dir($qrDir)) {
            mkdir($qrDir, 0777, true); // Create directory if it doesn't exist
        }
        $qrCodePath = $qrDir . $uniqueID . ".png"; // File path for QR code
        QRcode::png($qrContent, $qrCodePath, QR_ECLEVEL_L, 4); // Generate QR code with error correction level

        // Insert approved employee into employee_details table with QR code path
        $stmt = $conn->prepare(
            "INSERT INTO employee_details (unique_id, title, name, email, phone, password, gender, photo, status, qr_code_path)
            SELECT ?, title, name, email, phone, password, gender, photo, 'Active', ?
            FROM employee_activations WHERE id = ?"
        );
        $stmt->bind_param("ssi", $uniqueID, $qrCodePath, $id);

        if ($stmt->execute()) {
            // Update the employee_activations status to "Approved"
            $stmt = $conn->prepare("UPDATE employee_activations SET status = 'Approved' WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();

            // Remove employee from the activations page (don't delete from database)
            echo "<script>
            alert('Employee approved with Unique ID: $uniqueID.');
            window.location.href = 'employee_activations.php'; // Redirect to activations page
        </script>";
        exit();

        } else {
            echo "Error inserting into employee_details: " . $stmt->error;
        }
    } elseif ($action === "reject") {
        // Update the employee_activations status to "Rejected"
        $stmt = $conn->prepare("UPDATE employee_activations SET status = 'Rejected' WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            echo "<script>
            alert('Employee activation rejected.');
            window.location.href='employee_activations.php'; 
            </script>";
        } else {
            echo "Error rejecting employee: " . $stmt->error;
        }
    }

    $stmt->close();
}

$conn->close();
?>