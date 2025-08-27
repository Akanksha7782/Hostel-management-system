<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hostel Notice Board</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <header>
        <h1>Hostel Notice Board</h1>
    </header>
    
    <main>
        <div class="notice-board">
            <h2>Latest Notices</h2>
            <ul id="notice-list">
                <!-- Existing Notices (Example Entries) -->
                <li>
                    <a href="notices/hostel-maintenance.pdf" target="_blank">Hostel Maintenance - 01 March 2025</a>
                </li>
                <li>
                    <a href="notices/internet-downtime.pdf" target="_blank">Internet Downtime Notice - 27 Feb 2025</a>
                </li>
            </ul>

            

                <form action="php/upload_notice.php" method="post" enctype="multipart/form-data">
                    <input type="file" name="notice_file" accept="application/pdf" required>
                    <button type="submit">Upload Notice</button>
                </form>
            </div>
        </div>
    </main>
    
    <footer>
        <p>&copy; 2025 Hostel Management. All Rights Reserved.</p>
    </footer>

    <script src="../js/script.js"></script>
</body>
</html>

