<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hostel Signup</title>
    <link rel="stylesheet" href="css/styles3.css">
</head>
<body>
    <div class="container">
        <form action="signupp.php" method="POST" enctype="multipart/form-data">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>

            <label for="smart_id">Smart ID:</label>
            <input type="text" id="smart_id" name="smart_id" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <label for="role">Role:</label>
            <select name="role" id="role" required>
                <option value="">Select Role</option>
                <option value="student">student</option>
                <option value="warden">warden</option>
                <option value="head_warden">head_warden</option>
            </select>

            <label for="hostel">Hostel:</label>
            <select name="hostel_id" id="hostel" required>
                <option value="">Select Hostel</option>
                <option value="sangam hostel">Sangam Hostel</option>
                <option value="sadam hostel">Sadam Hostel</option>
                <option value="gangotri hostel">Gangotri Hostel</option>
            </select>
            

            <label for="photo">Upload Photo:</label>
            <input type="file" id="photo" name="photo" accept="image/*" required>

            <button type="submit">Sign Up</button>
        </form>
    </div>
</body>
</html>
