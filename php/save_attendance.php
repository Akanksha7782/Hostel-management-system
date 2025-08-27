<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST["student_name"])) {
    $name = htmlspecialchars($_POST["student_name"]);
    $timestamp = date("Y-m-d H:i:s");
    $entry = "$timestamp - $name\n";

    file_put_contents("attendance_log.txt", $entry, FILE_APPEND);

    echo "<h2 style='text-align:center;'>Attendance marked for $name at $timestamp</h2>";
    echo "<p style='text-align:center;'><a href='attendance.php'>Go back</a></p>";
} else {
    echo "Invalid submission.";
}
?>