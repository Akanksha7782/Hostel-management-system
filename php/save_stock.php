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
$hostel = $_POST['hostel'];
$Ingredient = $_POST['Ingredient'];
$Quantity = $_POST['Quantity'];

// SQL insert query
$sql = "INSERT INTO food_mgmt (hostel,Ingredient,Quantity) 
        VALUES ('$hostel', '$Ingredient', '$Quantity')";

// Execute query
if ($conn->query($sql) === TRUE) {
    echo "Food Item recorded successfully!";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// Close DB connection
$conn->close();
?>
