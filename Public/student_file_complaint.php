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
    $complaint_description = ($_POST['complaint_description']);

    $sql_insert = "INSERT INTO Complaint (Student_ID, Description) VALUES ('$student_id', '$complaint_description')";

    if ($conn->query($sql_insert) === TRUE) {
        $message = "Your complaint has been submitted successfully!";
        $message_type = "success";
    } else {
        $message = "Error submitting complaint: " . $conn->error;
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
    <title>File a Complaint</title>
    <link rel="stylesheet" href="http://localhost/hms/Styles/student_dashboard.css">
</head>
<body>
    <header class="navbar">
        <div class="container">
            <div class="logo-container">
                <h1>Hostel Management System</h1>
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
        <h1>File a Complaint</h1>
        
        <?php if (!empty($message)): ?>
            <p style="color: <?php echo ($message_type == 'error') ? 'red' : 'green'; ?>;"><?php echo ($message); ?></p>
        <?php endif; ?>

        <form action="http://localhost/hms/Public/student_file_complaint.php" method="post" class="login-form">
            <label for="complaint_description">Please describe your complaint:</label>
            <textarea id="complaint_description" name="complaint_description" required></textarea>

            <button type="submit" class="submit-btn student-btn">Submit Complaint</button>
            <a href="http://localhost/hms/Public/student_complaint.php" class="submit-btn student-btn" style="text-align: center; margin-top: 10px; background-color: #6c757d;">Back to Complaints</a>
        </form>
    </div>

</body>
</html>
