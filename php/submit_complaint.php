<?php
// submit_complaint.php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hms";

// Create DB connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check DB connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// If form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $room = $_POST['room'];
    $type = $_POST['type'];
    $description = $_POST['description'];

    // SQL Insert query
    $sql = "INSERT INTO complaint_box (name, room, type, description) 
            VALUES ('$name', '$room', '$type', '$description')";

    if ($conn->query($sql) === TRUE) {
        echo "Complaint submitted successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>