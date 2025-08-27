<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health Emergency Form</title>
    <link rel="stylesheet" href="../css/styles10.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <span class="symbol" style="color: rgb(197, 50, 50);font-size: 79px;font-weight: bolder;">+</span>
            <h2>Health Emergency</h2>
            <span class="symbol" style="color: rgb(197, 50, 50);font-size: 79px;font-weight: bolder;">+</span>
        </div>
        <form action="php/insert_emergency.php" method="post"> 
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="class">Class:</label>
            <input type="text" id="class" name="class" required>

            <label for="room">Room No.:</label>
            <input type="text" id="room" name="room" required>

            <label for="issue">Issue:</label>
            <input type="text" id="issue" name="issue" required>

            <label for="description">Description:</label>
            <textarea id="description" name="description" rows="3"></textarea>

            <button type="submit">Submit</button>
        </form>
    </div>
</body>
</html>