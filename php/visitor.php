<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visitor Form</title>
    <link rel="stylesheet" href="../css/styles8.css">
</head>
<body>
    <div class="container">
        <h2>Visitor</h2>
        <form action="insert_visitor.php" method="post" id="myForm" enctype="multipart/form-data">
            <label for="name">Name :</label>
            <input type="text" id="name" name="name" required>

            <label for="relation">Relation :</label>
            <input type="text" id="relation" name="relation" required>

            <label for="phone">Phone No :</label>
            <input type="tel" id="phone" name="phone" required>

            <label for="date">Date :</label>
            <input type="date" id="date" name="date" required>

            <label for="time">Time :</label>
            <input type="time" id="time" name="time" required>

            <label for="studentName">Student Name :</label>
            <input type="text" id="studentName" name="studentName" required>

            <label for="class">Class :</label>
            <input type="text" id="class" name="class" required>

            <label for="room">Room No :</label>
            <input type="text" id="room" name="room" required>

            <label for="signature">Signature :</label>
            <input type="text" id="signature" name="signature" required>

            <!-- New File Input for Image Upload -->
            <label for="visitorImage">Upload Image:</label>
            <input type="file" id="visitorImage" name="visitorImage" accept="image/*">

            <button type="submit">Submit</button>
        </form>
    </div>
</body>
</html>
