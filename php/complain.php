<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hostel Complaint Box</title>
    <link rel="stylesheet" href="../css/complain.css">
</head>
<body>

    <div class="container">
        <h2>Hostel Complaint Box</h2>
        <p>Submit your complaints and we will address them as soon as possible.</p>
        
        <form action="php/submit_complaint.php" method="POST" enctype="multipart/form-data">
            <!-- Name Input -->
            <label for="name">Your Name:</label>
            <input type="text" id="name" name="name" placeholder="Enter your name" required>

            <!-- Room Number Input -->
            <label for="room">Room Number:</label>
            <input type="text" id="room" name="room" placeholder="Enter your room number" required>

            <!-- Complaint Type -->
            <label for="type">Complaint Type:</label>
            <select id="type" name="type" required>
                <option value="" disabled selected>Select complaint type</option>
                <option value="Maintenance">Maintenance</option>
                <option value="Cleanliness">Cleanliness</option>
                <option value="Food Quality">Food Quality</option>
                <option value="Noise Disturbance">Noise Disturbance</option>
                <option value="Other">Other</option>
            </select>

            <!-- Complaint Description -->
            <label for="description">Complaint Description:</label>
            <textarea id="description" name="description" rows="4" placeholder="Describe your issue in detail" required></textarea>

           

            <!-- Buttons -->
            <div class="button-group">
                <button type="submit" class="submit-btn">Submit Complaint</button>
                <button type="reset" class="reset-btn">Reset</button>
            </div>
        </form>
    </div>

</body>
</html>
