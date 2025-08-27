<?php
include 'cons.php';

$sql = "SELECT * FROM food_mgmt ORDER BY hostel DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Food Logs</title>
    <style>
        table {
            border-collapse: collapse;
            width: 90%;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid #aaa;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #222;
            color: #fff;
        }
        tr:nth-child(even) {
            background-color: #eee;
        }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Food Management Entries</h2>
    <table>
        <tr>
            <th>Hostel</th>
            <th>Ingredient</th>
            <th>Quantity</th>
        </tr>

        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['hostel']}</td>
                        <td>{$row['Ingredient']}</td>
                        <td>{$row['Quantity']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='9'>No records found</td></tr>";
        }
        $conn->close();
        ?>
    </table>
</body>
</html>