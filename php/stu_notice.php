<!DOCTYPE html>
<html>
<head>
  <title>Student Notice Board</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f6f8;
      color: #333;
      margin: 0;
      padding: 20px;
    }

    h1 {
      text-align: center;
      background-color: #2c3e50;
      color: white;
      padding: 20px;
      border-radius: 10px;
    }

    ul {
      list-style-type: none;
      padding: 0;
      max-width: 600px;
      margin: 30px auto;
    }

    li {
      background-color: #ffffff;
      border: 1px solid #ccc;
      padding: 15px;
      margin-bottom: 10px;
      border-radius: 8px;
      transition: background-color 0.3s ease;
    }

    li:hover {
      background-color: #eaf2f8;
    }

    a {
      text-decoration: none;
      color: #2980b9;
      font-weight: bold;
    }

    a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <h1>Hostel Notices for Students</h1>
  <ul>
    <?php
    $pdfs = glob("*.pdf"); // Finds all PDFs in the current folder
    if (empty($pdfs)) {
        echo "<li>No notices uploaded yet.</li>";
    } else {
        foreach ($pdfs as $file) {
            echo "<li><a href='$file' target='_blank'>" . htmlspecialchars($file) . "</a></li>";
        }
    }
    ?>
  </ul>
</div>
</body>
</html>