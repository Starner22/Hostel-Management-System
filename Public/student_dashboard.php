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


$sql = "SELECT s.First_name, s.Last_name, r.RoomNumber, h.Name AS HostelName
        FROM Student s
        LEFT JOIN Room r ON s.Room_ID = r.Room_ID
        LEFT JOIN Hostel h ON r.Hostel_ID = h.Hostel_ID
        WHERE s.Student_ID = '$student_id'";
$result = $conn->query($sql);

$room_number = "Not yet allocated";
$hostel_name = "Not yet allocated";
$student_first_name = "";
$student_last_name = "";

if ($result->num_rows > 0) {
    $student_details = $result->fetch_assoc();
    $student_first_name = $student_details['First_name'];
    $student_last_name = $student_details['Last_name'];
    
    if ($student_details['RoomNumber']) {
        $room_number = $student_details['RoomNumber'];
        $hostel_name = $student_details['HostelName'];
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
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
        <div class="dashboard-header">
            <h1>Welcome, <?php echo ($student_first_name); ?>!</h1>
            <p>Your Current Hostel: <strong><?php echo ($hostel_name); ?></strong></p>
            <p>Your Current Room: <strong><?php echo ($room_number); ?></strong></p>
        </div>
    </div>
</body>
</html>
