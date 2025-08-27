<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit();
}

// Prevent browser cache after logout
header("Expires: Tue, 01 Jan 2000 00:00:00 GMT");
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Pragma: no-cache");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Student Dashboard</title>
  <link rel="stylesheet" href="../css/styles4.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet" />
  <script>
    function toggleSidebar() {
      document.querySelector('.sidebar').classList.toggle('active');
    }
  </script>
</head>
<body>

  <!-- Header -->
  <header class="main-header">
    <div class="menu-toggle" onclick="toggleSidebar()">☰</div>
    <h2>🏠 Student Dashboard</h2>
  </header>

  <!-- Sidebar -->
  <aside class="sidebar">
    <ul>
      <li><a href="complain.php">📝 Complaint Box</a></li>
      <li><a href="notice.php">📢 Notice Board</a></li>
      <li><a href="Triplog.php">🧳 Trip Log</a></li>
      <li><a href="Health_Emergency.php">🚑 Health Emergency</a></li>
      <li><a href="smenu.php">🍽 Mess Menu</a></li>
      <li><a href="visitor.php">🚶 Visitors</a></li>
    </ul>
  </aside>

  <!-- Main Content -->
  <main class="main-content">
    <div class="content-area">
      <h3>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h3>
      <div class="user-control-bar">
        <span>👤 <?php echo htmlspecialchars($_SESSION['username']); ?></span>
        <a href="logout.php" class="logout-btn">Logout</a>
      </div>
      <p>Select an option from the sidebar to begin.</p>
    </div>
  </main>

</body>
</html>