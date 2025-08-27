<!DOCTYPE html>
<html>
<head>
  <title>Warden Attendance View</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f6f8;
      padding: 40px;
    }

    h2 {
      text-align: center;
      color: #2c3e50;
    }

    table {
      width: 80%;
      margin: 20px auto;
      border-collapse: collapse;
      background: #fff;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    th, td {
      padding: 12px 15px;
      border: 1px solid #ccc;
      text-align: center;
    }

    th {
      background-color: #2980b9;
      color: white;
    }

    tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    tr:hover {
      background-color: #eaf2f8;
    }
  </style>
</head>
<body>
  <h2>Attendance Log for Warden</h2>
  <table>
    <tr>
      <th>Date & Time</th>
      <th>Student Name</th>
    </tr>

    <?php
    $file = 'attendance_log.txt';

    if (file_exists($file)) {
        $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($lines as $line) {
            // Split the line into date and name
            if (strpos($line, ' - ') !== false) {
                list($datetime, $name) = explode(' - ', $line, 2);
                echo "<tr><td>$datetime</td><td>" . htmlspecialchars($name) . "</td></tr>";
            }
        }
    } else {
        echo "<tr><td colspan='2'>No attendance data found.</td></tr>";
    }
    ?>
  </table>
</body>
</html>