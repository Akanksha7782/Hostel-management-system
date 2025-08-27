<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_FILES["notice_file"]) && $_FILES["notice_file"]["error"] == 0) {
        $uploadDir = __DIR__ . "/"; // Current folder
        $fileName = basename($_FILES["notice_file"]["name"]);
        $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if ($fileType !== "pdf") {
            echo "Only PDF files are allowed.";
            exit;
        }

        $targetFile = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES["notice_file"]["tmp_name"], $targetFile)) {
            echo "Notice uploaded successfully.<br>";
            echo "<a href='notice_board.html'>Back</a>";
        } else {
            echo "Failed to upload notice.";
        }
    } else {
        echo "No file uploaded or upload error.";
    }
}
?>