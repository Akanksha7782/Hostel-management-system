<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hostel Management Login</title>
    <link rel="stylesheet" href="../css/styles2.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h2>Log In to Your Account</h2>
            <form action="authentication.php" method="post" enctype="multipart/form-data">
                <div class="input-group">
                    <input type="text" name="hostel_name" placeholder="Hostel Name" required>
                </div>
                <div class="input-group">
                    <input type="text" name="username" placeholder="Username" required>
                </div>
                <div class="input-group">
                    <input type="text" name="smart_id" placeholder="Smart ID" required>
                </div>
                <div class="input-group" id="img">
                    <label for="profile">Upload Profile Image:</label>
                    <input type="file" name="profile" id="profile" accept="image/*" required>
                </div>
                <div class="input-group">
                    <input type="password" name="password" id="password" placeholder="Password" required>
                </div>
                <button type="submit">Log In</button>
            </form>
        </div>
        <div class="background-shape"></div>
        <div class="title-text">
            <h1>HOSTEL <br> MANAGEMENT <br> SYSTEM</h1>
        </div>
    </div>
    <script src="../js/script.js"></script>
</body>
</html>
