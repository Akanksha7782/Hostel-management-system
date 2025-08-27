<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trip Log</title>
    <link rel="stylesheet" href="../css/styles9.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <span class="menu">&#9776;</span>
            <h2>Trip Log</h2>
            <span class="circle"></span>
        </div>
        <form action="trip_submit.php" method="post" enctype="multipart/form-data"> 
            <label for="date">Date of Leaving:</label>
            <input type="date" id="date" name="date">

            <label for="time">Time:</label>
            <input type="time" id="time" name="time">

            <label for="destination">Destination:</label>
            <input type="text" id="destination" name="destination">

            <label for="duration">Duration:</label>
            <input type="text" id="duration" name="duration">

            <label>Leaving alone?</label>
            <input type="radio" id="yes" name="alone" value="yes">
            <label for="yes">Yes</label>
            <input type="radio" id="no" name="alone" value="no">
            <label for="no">No</label>

            <label for="details">If No, then details:</label>
            <input type="text" id="details" name="details">

            <!-- Signatures Section -->
            <div class="signatures">
                <div class="signature-box">
                    <label for="student-sign">Student Sign:</label>
                    <input type="file" id="student-sign" accept="image/jpeg">
                </div>
                <div class="signature-box">
                    <label for="warden-sign">Warden Sign:</label>
                    <input type="file" id="warden-sign" accept="image/jpeg">
                </div>
            </div>

            <button type="submit">Submit</button>
        </form>
    </div>
</body>
</html>