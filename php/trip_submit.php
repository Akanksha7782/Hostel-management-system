<?php
// DB config (use your actual credentials)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hms";

// Create DB connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';
    $destination = $_POST['destination'] ?? '';
    $duration = $_POST['duration'] ?? '';
    $alone = $_POST['alone'] ?? '';
    $details = $_POST['details'] ?? '';

    // Handle file uploads
    $studentSignPath = '';
    $wardenSignPath = '';

    if (isset($_FILES['student_sign']) && $_FILES['student_sign']['error'] == 0) {
        $studentSignPath = 'uploads/student_' . time() . '.jpg';
        move_uploaded_file($_FILES['student_sign']['tmp_name'], $studentSignPath);
    }

    if (isset($_FILES['warden_sign']) && $_FILES['warden_sign']['error'] == 0) {
        $wardenSignPath = 'uploads/warden_' . time() . '.jpg';
        move_uploaded_file($_FILES['warden_sign']['tmp_name'], $wardenSignPath);
    }

    // Prepare and insert into DB
    $stmt = $conn->prepare("INSERT INTO trips (trip_date, trip_time, destination, duration, alone, details, student_sign, warden_sign) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $date, $time, $destination, $duration, $alone, $details, $studentSignPath, $wardenSignPath);

    if ($stmt->execute()) {
        echo "Trip log submitted successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>