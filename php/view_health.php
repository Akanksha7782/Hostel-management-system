<?php
include 'cons.php'; // or paste your DB connection code here

$sql = "SELECT * FROM health_emergencies ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Health Emergency Records</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        h2 {
            text-align: center;
            margin: 20px;
        }
        table {
            width: 90%;
            margin: auto;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #999;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #222;
            color: #fff;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h2>Health Emergency Records</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Class</th>
            <th>Room</th>
            <th>Issue</th>
            <th>Description</th>
        </tr>

        <?php
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['class']}</td>
                        <td>{$row['room']}</td>
                        <td>{$row['issue']}</td>
                        <td>{$row['description']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No health emergencies reported</td></tr>";
        }

        $conn->close();
        ?>
    </table>
</body>
</html>