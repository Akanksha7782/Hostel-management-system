<?php
date_default_timezone_set("Asia/Kolkata"); // Set your timezone

$currentHour = (int) date("H");

if ($currentHour < 21) {
    echo "<h2 style='text-align:center; color: red;'>Attendance can only be marked after 9:00 PM</h2>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Student Attendance</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f6f8;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .attendance-box {
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 400px;
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #2c3e50;
    }

    input[type="text"] {
      width: 100%;
      padding: 10px;
      margin: 10px 0 20px 0;
      border-radius: 5px;
      border: 1px solid #ccc;
    }

    input[type="submit"] {
      background-color: #2980b9;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 5px;
      cursor: pointer;
      width: 100%;
    }

    input[type="submit"]:hover {
      background-color: #1f6391;
    }
  </style>
</head>
<body>
  <div class="attendance-box">
    <h2>Mark Your Attendance</h2>
    <form method="post" action="save_attendance.php">
      <input type="text" name="student_name" placeholder="Enter your name" required>
      <input type="text" name="room _no" placeholder="Enter your room no" required>
      <input type="submit" value="Submit Attendance">
    </form>
  </div>
</body>
</html>