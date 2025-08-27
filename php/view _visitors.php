<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hms"; // Your actual database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all visitor records
$sql = "SELECT * FROM visitors ORDER BY visit_date DESC, visit_time DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Visitor Records</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #555;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #eee;
        }
    </style>
</head>
<body>
    <h2>Visitor Records</h2>

    <?php if ($result->num_rows > 0): ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Relation</th>
            <th>Phone</th>
            <th>Date</th>
            <th>Time</th>
            <th>Student Name</th>
            <th>Class</th>
            <th>Room</th>
            <th>Signature</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row["id"] ?></td>
            <td><?= $row["name"] ?></td>
            <td><?= $row["relation"] ?></td>
            <td><?= $row["phone"] ?></td>
            <td><?= $row["visit_date"] ?></td>
            <td><?= $row["visit_time"] ?></td>
            <td><?= $row["student_name"] ?></td>
            <td><?= $row["class"] ?></td>
            <td><?= $row["room"] ?></td>
            <td><?= $row["signature"] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <?php else: ?>
        <p>No visitor records found.</p>
    <?php endif; ?>

    <?php $conn->close(); ?>
</body>
</html>