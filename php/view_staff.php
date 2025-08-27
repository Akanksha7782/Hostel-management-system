<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "hms";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM staff_mgmt");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Saved Staff List</title>
  <style>
    table { border-collapse: collapse; width: 60%; margin: 20px auto; }
    th, td { padding: 10px; border: 1px solid #ccc; }
    th { background-color: #f4f4f4; }
  </style>
</head>
<body>
  <h2 style="text-align: center;">Stored Staff List</h2>
  <table>
    <tr>
      <th>Name</th>
      <th>Occupation</th>
      <th>Hostel</th>
      <th>Mobile_no</th>
      <th>Is_regular?</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()) { ?>
    <tr>
      <td><?= htmlspecialchars($row['Name']) ?></td>
      <td><?= htmlspecialchars($row['Occupation']) ?></td>
      <td><?= htmlspecialchars($row['Hostel']) ?></td>
      <td><?= htmlspecialchars($row['Mobile_no']) ?></td>
      <td><?= htmlspecialchars($row['Is_regular']) ?></td>
    </tr>
    <?php } ?>
  </table>
</body>
</html>

<?php $conn->close(); ?>
