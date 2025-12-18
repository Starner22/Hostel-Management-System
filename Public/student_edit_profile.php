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
    $first_name = ($_POST['first_name']);
    $last_name = ($_POST['last_name']);
    $email = ($_POST['email']);
    $phone = ($_POST['phone']);

    $sql_update_details = "UPDATE Student SET First_name = '$first_name', Last_name = '$last_name', Email = '$email', Phone = '$phone' WHERE Student_ID = '$student_id'";

    if ($conn->query($sql_update_details) === TRUE) {
        $message = "Profile updated successfully!";
        $message_type = "success";
        $_SESSION['user_name'] = $first_name;
    } else {
        $message = "Error updating record: " . $conn->error;
        $message_type = "error";
    }
}

$sql_fetch = "SELECT First_name, Last_name, Email, Phone FROM Student WHERE Student_ID = '$student_id'";
$result = $conn->query($sql_fetch);

if ($result->num_rows > 0) {
    $student_data = $result->fetch_assoc();
} else {
    $message = "Error: Student data not found.";
    $message_type = "error";
    $student_data = array("First_name" => "", "Last_name" => "", "Email" => "", "Phone" => "");
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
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
        <h1>Edit Profile</h1>
        
        <?php if (!empty($message)): ?>
            <p style="color: <?php echo ($message_type == 'error') ? 'red' : 'green'; ?>;"><?php echo ($message); ?></p>
        <?php endif; ?>

        <form action="http://localhost/hms/Public/student_edit_profile.php" method="post" class="login-form">

            <label for="first_name">First Name:</label>
            <input type="text" id="first_name" name="first_name" value="<?php echo ($student_data['First_name']); ?>" required>

            <label for="last_name">Last Name:</label>
            <input type="text" id="last_name" name="last_name" value="<?php echo ($student_data['Last_name']); ?>" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo ($student_data['Email']); ?>" required>

            <label for="phone">Phone:</label>
            <input type="text" id="phone" name="phone" value="<?php echo ($student_data['Phone']); ?>">
            
            <a href="http://localhost/hms/Public/student_edit_profile_password.php" class="submit-btn student2-btn">Edit Password</a>
            <button type="submit" class="submit-btn student-btn">Update Profile</button>
        </form>
    </div>

</body>
</html>
