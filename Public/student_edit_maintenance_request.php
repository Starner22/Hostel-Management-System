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
$request_id = null;
$request_description = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_request'])) {
    $request_id = ($_POST['request_id']);
    $new_description = ($_POST['request_description']);
    
    $sql_update = "UPDATE MaintenanceRequest SET Description = '$new_description' WHERE Request_ID = '$request_id' AND Student_ID = '$student_id' AND (Status = 'Open' OR Status = 'Pending')";

    if ($conn->query($sql_update) === TRUE) {
        if ($conn->affected_rows > 0) {
            $message = "Request updated successfully!";
            $message_type = "success";

            header("Location: student_maintenance_requests.php");
            exit();
        } else {
            $message = "Could not update request. It may have already been processed or you do not have permission.";
            $message_type = "error";
        }
    } else {
        $message = "Error updating maintenance request: " . $conn->error;
        $message_type = "error";
    }
}

if (isset($_GET['request_id'])) {
    $request_id = ($_GET['request_id']);
    
    $sql_fetch = "SELECT Description, Status FROM MaintenanceRequest WHERE Request_ID = '$request_id' AND Student_ID = '$student_id'";
    $result_fetch = $conn->query($sql_fetch);

    if ($result_fetch->num_rows > 0) {
        $request_data = $result_fetch->fetch_assoc();
        
        if ($request_data['Status'] == 'Open' || $request_data['Status'] == 'Pending') {
            $request_description = $request_data['Description'];
        } else {
            $message = "This request is currently In Progress or Completed and cannot be edited.";
            $message_type = "error";
            $request_id = null; 
        }
    } else {
        $message = "Request not found or you do not have permission to edit it.";
        $message_type = "error";
        $request_id = null; 
    }
} else {
    $message = "No request ID provided for editing.";
    $message_type = "error";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Maintenance Request</title>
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
        <h1>Edit Request</h1>
        
        <?php if (!empty($message)): ?>
            <p style="color: <?php echo ($message_type == 'error') ? 'red' : 'green'; ?>;"><?php echo ($message); ?></p>
        <?php endif; ?>

        <?php if ($request_id !== null): ?>
            <form action="student_edit_maintenance_request.php" method="post" class="login-form">
                <input type="hidden" name="request_id" value="<?php echo ($request_id); ?>">
                <label for="request_description">Edit your request description:</label>
                <textarea id="request_description" name="request_description" required><?php echo ($request_description); ?></textarea>

                <button type="submit" name="update_request" class="submit-btn student-btn">Update Request</button>
                <a href="student_maintenance_requests.php" class="submit-btn student-btn" style="text-align: center; margin-top: 10px; background-color: #6c757d;">Back to Requests</a>
            </form>
        <?php endif; ?>
    </div>

</body>
</html>
