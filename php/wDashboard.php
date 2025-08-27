<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'warden') { 
    header("Location: login.php");
    exit();
}

// Optional but recommended: prevent browser cache after logout
header("Expires: Tue, 01 Jan 2000 00:00:00 GMT");
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="../css/styles5.css">
</head>
<body>

    <div class="container">
        <!-- Sidebar -->
        <nav class="sidebar">
            <div class="menu-icon">&#9776;</div>
            <ul>
                <li><a href="#">Counting Log</a></li>
                <li><a href="stock.php">Food Management</a></li>
                <li><a href="view-stock.php">Stock List</a></li>
                <li><a href="staff.php">Staff Management</a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <div class="main-content">
            <header>
                <h2>Dashboard</h2>
                             <button class="logout"><a href="logout.php">Logout</a></button>
            </header>

            <section class="content-area">
                <!-- Placeholder for future content -->
                <p>Welcome to the dashboard! Select an option from the menu.</p>
            </section>
        </div>
    </div>

</body>
</html>






