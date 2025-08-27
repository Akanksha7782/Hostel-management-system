<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Management</title>
    <link rel="stylesheet" href="../css/styles12.css">
    <style>
        body {
    font-family: Arial, sans-serif;
    background-color: #cdcdddeb;
    color: #081165;
    padding: 20px;
  }
    </style>
</head>
<body>
    <div class="Staff List">
        <h2>Staff List</h2>
    </div>
    <div class="container">
        <div class="header">
            
                        <h2>Staff Management</h2>
            
            <a href="wDashboard.php" class="inline-btn">Go back to Dashboard</a>
        </div>
        <form action="save_staff.php" method="post"> 
            <label for="Name">Name:</label>
            <input type="text" id="Name" name="Name" required>

            <label for="Occupation">Occupation:</label>
            <input type="text" id="Occupation" name="Occupation" required>

            <label for="Hostel">Hostel:</label>
            <input type="text" id="Hostel" name="Hostel" required>

            <label for="Mobile_no">Mobile_no:</label>
            <input type="int" id="Mobile_no" name="Mobile_no" required>
            
            <label for="Is_regular">Is_regular(Yes/No):</label>
            <input type="text" id="Is_regular" name="Is_regular" required>
            
            <button type="submit">Submit</button>
            <br>
        
        </form>
    </div>