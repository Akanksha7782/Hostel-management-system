<?php
// Database config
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

// Fetch data
$sql = "SELECT * FROM trips ORDER BY created_at DESC";
$result = $conn->query($sql);

// Display data
echo "<h2>Trip Log Records</h2>";

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='10'>";
    echo "<tr>
            <th>ID</th>
            <th>Date</th>
            <th>Time</th>
            <th>Destination</th>
            <th>Duration</th>
            <th>Alone</th>
            <th>Details</th>
            <th>Student Sign</th>
            <th>Warden Sign</th>
          </tr>";

    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['trip_date']}</td>
                <td>{$row['trip_time']}</td>
                <td>{$row['destination']}</td>
                <td>{$row['duration']}</td>
                <td>{$row['alone']}</td>
                <td>{$row['details']}</td>
                <td><img src='{$row['student_sign']}' width='100'></td>
                <td><img src='{$row['warden_sign']}' width='100'></td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "No trip records found.";
}

$conn->close();
?>