<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hms"; 


$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Collect form data
$name = $_POST['name'];
$class = $_POST['class'];
$room = $_POST['room'];
$issue = $_POST['issue'];
$description = $_POST['description'];

// SQL insert query
$sql = "INSERT INTO health_emergencies (name, class, room, issue, description) 
        VALUES ('$name', '$class', '$room', '$issue', '$description')";

// Execute query
if ($conn->query($sql) === TRUE) {
    echo "Health emergency reported successfully!";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// Close DB connection
$conn->close();
?>