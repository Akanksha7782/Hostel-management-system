<?php
// Database connection
$servername = "localhost";
$username = "root"; 
$password = "";     
$dbname = "hms";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get POST values
$name = $_POST['name'];
$relation = $_POST['relation'];
$phone = $_POST['phone'];
$visit_date = $_POST['date'];
$visit_time = $_POST['time'];
$student_name = $_POST['studentName'];
$class = $_POST['class'];
$room = $_POST['room'];
$signature = $_POST['signature'];

// Handle image upload
$imagePath = "";
if (isset($_FILES["visitorImage"]) && $_FILES["visitorImage"]["error"] == 0) {
    $targetDir = "../uploads/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }
    $fileName = basename($_FILES["visitorImage"]["name"]);
    $imagePath = $targetDir . time() . "_" . $fileName;
    if (!move_uploaded_file($_FILES["visitorImage"]["tmp_name"], $imagePath)) {
        echo "Failed to upload image.";
        exit;
    }
}

// Insert into database
$sql = "INSERT INTO visitors (name, relation, phone, visit_date, visit_time, student_name, class, room, signature, image)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssssssss", $name, $relation, $phone, $visit_date, $visit_time, $student_name, $class, $room, $signature, $imagePath);

if ($stmt->execute()) {
    echo "Visitor information saved successfully.";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
