<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'head_warden') {  // or 'admin', 'warden'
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
    <link rel="stylesheet" href="../css/styles6.css">
</head>
<body id="head-warden-dashboard">
    
        
    <div class="container">
        <!-- Sidebar -->
        <nav class="sidebar">
            <div class="menu-icon">&#9776;</div>
            <ul>
                <li><a href="view_trip.php">Leave Application Approval</a></li>
                <li><a href="menu.php">Meal Planning</a></li>
                <li><a href="notice.php">Notice Board Updation</a></li>
                <li><a href="view _visitors.php">Guardian Log</a></li>
                <li><a href="view_courier.php">Courier Log</a></li>
                <li><a href="view_staff.php">Staff Management</a></li>
                <li><a href="view-stock.php">Stock List</a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <div class="main-content">
            <header>
                <h2>Dashboard</h2>
                <button class="logout"><a href="logout.php">Logout</a></button>
            </header>

            
               
        </div>
    </div>

</body>
</html>





