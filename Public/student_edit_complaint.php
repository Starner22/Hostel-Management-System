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
$complaint_id = null;
$complaint_description = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_complaint'])) {
    $complaint_id = ($_POST['complaint_id']);
    $new_description = ($_POST['complaint_description']);
    
    $sql_update = "UPDATE Complaint SET Description = '$new_description' WHERE Complaint_ID = '$complaint_id' AND Student_ID = '$student_id'";

    if ($conn->query($sql_update) === TRUE) {
        $message = "Complaint updated successfully!";
        $message_type = "success";

        header("Location: student_complaint.php");
        exit();
    } else {
        $message = "Error updating complaint: " . $conn->error;
        $message_type = "error";
    }
}

if (isset($_GET['complaint_id'])) {
    $complaint_id = ($_GET['complaint_id']);

    $sql_fetch = "SELECT Description FROM Complaint WHERE Complaint_ID = '$complaint_id' AND Student_ID = '$student_id'";
    $result_fetch = $conn->query($sql_fetch);

    if ($result_fetch->num_rows > 0) {
        $complaint_data = $result_fetch->fetch_assoc();
        $complaint_description = $complaint_data['Description'];
    } else {
        $message = "Complaint not found or you do not have permission to edit it.";
        $message_type = "error";
        $complaint_id = null; 
    }
} else {
    $message = "No complaint ID provided for editing.";
    $message_type = "error";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Complaint</title>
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
                    <a href="student_edit_profile.php">Edit Profile</a>
                    <a href="student_payment_history.php">Payment History</a>
                    <a href="student_maintenance_requests.php">Maintenance Requests</a>
                    <a href="student_file_complaint.php">File a Complaint</a>
                    <a href="http://localhost/hms/Login/logout.php">Logout</a>
                </ul>
            </nav>
        </div>
    </header>

    <div class="dashboard-container">
        <h1>Edit Complaint</h1>
        
        <?php if (!empty($message)): ?>
            <p style="color: <?php echo ($message_type == 'error') ? 'red' : 'green'; ?>;"><?php echo ($message); ?></p>
        <?php endif; ?>

        <?php if ($complaint_id !== null): ?>
            <form action="http://localhost/hms/Public/student_edit_complaint.php" method="post" class="login-form">
                <input type="hidden" name="complaint_id" value="<?php echo ($complaint_id); ?>">
                <label for="complaint_description">Edit your complaint description:</label>
                <textarea id="complaint_description" name="complaint_description" required><?php echo ($complaint_description); ?></textarea>

                <button type="submit" name="update_complaint" class="submit-btn student-btn">Update Complaint</button>
                <a href="http://localhost/hms/Public/student_complaint.php" class="submit-btn student-btn" style="text-align: center; margin-top: 10px; background-color: #6c757d;">Back to Complaints</a>
            </form>
        <?php endif; ?>
    </div>

</body>
</html>
