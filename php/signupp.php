<?php
include 'cons.php'; // Database connection file
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve and sanitize form data
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $smart_id = strtolower(trim($_POST['smart_id'] ?? ''));
    $hostel_name_input = strtolower(trim($_POST['hostel_id'] ?? ''));  // Use full hostel name input
    $role = trim($_POST['role'] ?? '');
    
    // Handle file upload
    if (isset($_FILES['photo'])) {
        $photo = $_FILES['photo']['name'] ?? '';
    } else {
        echo "No file uploaded.";
        exit();
    }

    // Map the hostel name directly without shortening it
    $hostel_name = $hostel_name_input;  // Use the full name passed from the form

    // Debug: Output the POST data to check for correct hostel name
    echo "<pre>";
    print_r($_POST);  // This will print all the form data including the hostel name
    echo "</pre>";

    // Validate name: only letters and spaces allowed
    if (!preg_match('/^[a-zA-Z ]+$/', $username)) {
        echo "Invalid name. Only letters and spaces are allowed.";
        exit();
    }

    // Validate smart_id based on role and hostel
    $valid = false;

    switch ($role) {
        case 'student':
            if (
                ($hostel_name === 'sangam hostel' && preg_match('/^abmca240\d{1,3}$/', $smart_id)) ||
                ($hostel_name === 'sadam hostel' && preg_match('/^btech240\d{1,3}$/', $smart_id)) ||
                ($hostel_name === 'gangotri hostel' && preg_match('/^hba240\d{1,3}$/', $smart_id))
            ) {
                $valid = true;
            }
            break;

        case 'warden':
            if (
                ($hostel_name === 'sangam hostel' && preg_match('/^warden240s\d{1,3}$/', $smart_id)) ||
                ($hostel_name === 'sadam hostel' && preg_match('/^warden240sd\d{1,3}$/', $smart_id)) ||
                ($hostel_name === 'gangotri hostel' && preg_match('/^warden240g\d{1,3}$/', $smart_id))
            ) {
                $valid = true;
            }
            break;

        case 'head_warden':
            if (
                ($hostel_name === 'sangam hostel' && preg_match('/^hwarden240s\d{1,3}$/', $smart_id)) ||
                ($hostel_name === 'sadam hostel' && preg_match('/^hwarden240sd\d{1,3}$/', $smart_id)) ||
                ($hostel_name === 'gangotri hostel' && preg_match('/^hwarden240g\d{1,3}$/', $smart_id))
            ) {
                $valid = true;
            }
            break;
    }

    if (!$valid) {
        echo "Invalid smart ID for the selected role and hostel.";
        exit();
    }

    // No password hashing (WARNING: Not secure for production)
    $plainPassword = $password;

    // Handle image upload
    $targetDir = "uploads/";
    $targetFile = $targetDir . time() . "_" . basename($photo);

    if (!move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFile)) {
        echo "Failed to upload profile image.";
        exit();
    }

    // Insert user into the database
    $stmt = $conn->prepare("INSERT INTO users (username, password, smart_id, hostel_name, profile_image, role) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $username, $plainPassword, $smart_id, $hostel_name, $targetFile, $role);

    if ($stmt->execute()) {
        echo "User registered successfully.";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>