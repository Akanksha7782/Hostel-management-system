<?php
 session_start(); 
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<pre>";
print_r($_POST);
echo "</pre>";


include 'cons.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $smart_id = $_POST['smart_id'] ?? '';
    $hostel_name = $_POST['hostel_name'] ?? ''; // added hostel_name

    if ($username && $password && $hostel_name) {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND hostel_name = ?");
        $stmt->bind_param("ss", $username, $hostel_name);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows === 1) {
            $user = $res->fetch_assoc();

            // Here you can check password directly or hash verification (if stored hashed)
            if ($password == $user['password']) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                // Redirect based on the user's role
                switch ($user['role']) {
                    case 'student':
                        header("Location: sDashboard.php");
                        break;
                    case 'warden':
                        header("Location: wDashboard.php");
                        break;
                    case 'head_warden':
                        header("Location: hWarden.php");
                        break;
                    default:
                        echo "Unknown role.";
                }
                exit();
            } else {
                echo "Incorrect password.";
            }
        } else {
            echo "User not found or hostel name does not match.";
        }
    } else {
        echo "Please enter username, password, and hostel name.";
    }
} else {
    echo "Invalid request.";
}
?>
