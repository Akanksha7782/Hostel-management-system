<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "hms";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM food_mgmt");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Saved Stock List</title>
  <style>
    table { border-collapse: collapse; width: 60%; margin: 20px auto; }
    th, td { padding: 10px; border: 1px solid #ccc; }
    th { background-color: #f4f4f4; }
  </style>
</head>
<body>
  <h2 style="text-align: center;">Stored Stock List</h2>
  <table>
    <tr>
      <th>Ingredient</th>
      <th>Quantity</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()) { ?>
    <tr>
      <td><?= htmlspecialchars($row['Ingredient']) ?></td>
      <td><?= htmlspecialchars($row['Quantity']) ?></td>
    </tr>
    <?php } ?>
  </table>
</body>
</html>

<?php $conn->close(); ?>
