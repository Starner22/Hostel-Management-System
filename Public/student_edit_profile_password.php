<?php
session_start();

$conn = new mysqli("localhost", "root", "", "hms");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'student') {
    header("Location: http://localhost/hms/Login/login_student.php");
    exit();
}

$student_id = $_SESSION['user_id'];
$message = "";
$message_type = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $current_password = ($_POST['current_password']);
    $new_password = ($_POST['new_password']);

    $sql_check_pass = "SELECT Password FROM Student WHERE Student_ID = '$student_id'";
    $result_pass = $conn->query($sql_check_pass);

    if ($result_pass->num_rows > 0) {
        $user = $result_pass->fetch_assoc();
        if ($user['Password'] === $current_password) {
            $sql_update_pass = "UPDATE Student SET Password = '$new_password' WHERE Student_ID = '$student_id'";

            if ($conn->query($sql_update_pass) === TRUE) {
                $message = "Password updated successfully!";
                $message_type = "success";
            } else {
                $message = "Error updating password: " . $conn->error;
                $message_type = "error";
            }
        } else {
            $message = "Error: Invalid current password.";
            $message_type = "error";
        }
    } else {
        $message = "Error: User not found.";
        $message_type = "error";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Password</title>
    <link rel="stylesheet" href="http://localhost/hms/Styles/student_dashboard.css">
</head>
<body>
    <header class="navbar">
        <div class="container">
            <div class="logo-container">
                <a href="http://localhost/hms/Public/student_dashboard.php" id="project-title">
                    Hostel Management System
                </a>
            </div>
            <nav>
                <ul>
                    <a href="http://localhost/hms/Public/student_edit_profile.php">Edit Profile</a>
                    <a href="http://localhost/hms/Public/student_payment_history.php">Payment History</a>
                    <a href="http://localhost/hms/Public/student_maintenance_requests.php">Maintenance Requests</a>
                    <a href="http://localhost/hms/Public/student_complaint.php">Complaints</a>
                    <a href="http://localhost/hms/Login/logout.php">Logout</a>
                </ul>
            </nav>
        </div>
    </header>

    <div class="dashboard-container">
        <h1>Edit Password</h1>
        
        <?php if (!empty($message)): ?>
            <p style="color: <?php echo ($message_type == 'error') ? 'red' : 'green'; ?>;"><?php echo ($message); ?></p>
        <?php endif; ?>

        <form action="http://localhost/hms/Public/student_edit_profile_password.php" method="post" class="login-form">

            <label for="current_password">Current Password:</label>
            <input type="password" id="current_password" name="current_password" required>
            
            <label for="new_password">New Password:</label>
            <input type="password" id="new_password" name="new_password" required>

            <button type="submit" class="submit-btn student-btn">Update Password</button>
            <a href="http://localhost/hms/Public/student_edit_profile.php" class="submit-btn student-btn" >Back to Profile</a>
        </form>
    </div>

</body>
</html>
