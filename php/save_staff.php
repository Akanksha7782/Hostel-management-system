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
$Name = $_POST['Name'];
$Occupation = $_POST['Occupation'];
$Hostel = $_POST['Hostel'];
$Mobile_no = $_POST['Mobile_no'];
$Is_regular = $_POST['Is_regular'];

// SQL insert query
$sql = "INSERT INTO staff_mgmt (Name,Occupation,Hostel,Mobile_no,Is_regular) 
        VALUES ('$Name', '$Occupation', '$Hostel','$Mobile_no','$Is_regular')";

// Execute query
if ($conn->query($sql) === TRUE) {
    echo "Staff Data recorded successfully!";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// Close DB connection
$conn->close();
?>
