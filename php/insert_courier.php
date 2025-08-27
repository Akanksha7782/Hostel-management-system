<?php
include 'cons.php';

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $source = $_POST['source'];
    $type = $_POST['type'];
    $date = $_POST['date'];
    $sender = $_POST['sender'];
    $room_no = $_POST['room_no'];
    $sign = $_POST['sign'];
    $class_id = $_POST['class_id'];

    // Insert query
    $sql = "INSERT INTO courier_log (name, source, type, date, sender, room_no, sign, class_id)
            VALUES ('$name', '$source', '$type', '$date', '$sender', '$room_no', '$sign', '$class_id')";

    if ($conn->query($sql) === TRUE) {
        echo "Courier entry logged successfully!";
    } else {
        echo "Error: " . $conn->error;
    }

    $conn->close();
}
?>