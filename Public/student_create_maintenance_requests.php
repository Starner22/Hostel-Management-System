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

$sql_room_id = "SELECT Room_ID FROM Student WHERE Student_ID = '$student_id'";
$result_room_id = $conn->query($sql_room_id);

if ($result_room_id->num_rows > 0) {
    $row = $result_room_id->fetch_assoc();
    $room_id = $row['Room_ID'];
} else {
    $room_id = null;
    $message = "Error: Your Room ID could not be found. Please contact an administrator.";
    $message_type = "error";
}


if ($_SERVER["REQUEST_METHOD"] == "POST" && $room_id !== null) {
    $description = ($_POST['description']);
    $sql_insert = "INSERT INTO MaintenanceRequest (Student_ID, Room_ID, Description) VALUES ('$student_id', '$room_id', '$description')";

    if ($conn->query($sql_insert) === TRUE) {
        $message = "Your request has been submitted";
        $message_type = "success";
    } else {
        $message = "Error submitting request: " . $conn->error;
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
    <title>Create Maintenance Request</title>
    <!-- Links to the dashboard-specific CSS file -->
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
                    <<a href="http://localhost/hms/Public/student_edit_profile.php">Edit Profile</a>
                    <a href="http://localhost/hms/Public/student_payment_history.php">Payment History</a>
                    <a href="http://localhost/hms/Public/student_maintenance_requests.php">Maintenance Requests</a>
                    <a href="http://localhost/hms/Public/student_complaint.php">Complaints</a>
                    <a href="http://localhost/hms/Login/logout.php">Logout</a>
                </ul>
            </nav>
        </div>
    </header>

    <div class="dashboard-container">
        <h1>Create Request</h1>
        
        <?php if (!empty($message)): ?>
            <p style="color: <?php echo ($message_type == 'error') ? 'red' : 'green'; ?>;"><?php echo ($message); ?></p>
        <?php endif; ?>

        <form action="http://localhost/hms/Public/student_create_maintenance_requests.php" method="post" class="login-form">
            <label for="description">Please describe the issue:</label>
            <textarea id="description" name="description" required></textarea>

            <button type="submit" class="submit-btn student-btn">Submit Request</button>
            <a href="http://localhost/hms/Public/student_maintenance_requests.php" class="submit-btn student-btn" style="text-align: center; margin-top: 10px; background-color: #6c757d;">Back to Requests</a>
        </form>
    </div>

</body>
</html>
