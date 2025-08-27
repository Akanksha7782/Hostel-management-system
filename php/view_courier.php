<?php
include 'cons.php';

// Fetch all courier entries
$sql = "SELECT * FROM courier_log ORDER BY date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Courier Log Records</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #999;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #eee;
        }
    </style>
</head>
<body>
    <h2>Courier Log Records</h2>

    <?php
    if ($result->num_rows > 0) {
        echo "<table>";
        echo "<tr>
                <th>ID</th>
                <th>Name</th>
                <th>Source</th>
                <th>Type</th>
                <th>Date</th>
                <th>Sender</th>
                <th>Room No</th>
                <th>Sign</th>
                <th>Class ID</th>
              </tr>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['source']}</td>
                    <td>{$row['type']}</td>
                    <td>{$row['date']}</td>
                    <td>{$row['sender']}</td>
                    <td>{$row['room_no']}</td>
                    <td>{$row['sign']}</td>
                    <td>{$row['class_id']}</td>
                  </tr>";
        }

        echo "</table>";
    } else {
        echo "<p>No courier records found.</p>";
    }

    $conn->close();
    ?>
</body>
</html>