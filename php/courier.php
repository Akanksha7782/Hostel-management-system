<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courier log</title>
    <link rel="stylesheet" href="../css/styles11.css">
</head>
<body>
    <form action="php/insert_courier.php" method="POST">
        Name: <input type="text" name="name" required><br>
        Source: <input type="text" name="source" required><br>
        Type: <input type="text" name="type" required><br>
        Date: <input type="date" name="date" required><br>
        Sender: <input type="text" name="sender" required><br>
        Room No: <input type="text" name="room_no" required><br>
        Sign: <input type="text" name="sign" required><br>
        Class ID: <input type="text" name="class_id" required><br>
        <input type="submit" value="Log Courier">
      </form>
</body>
</html>