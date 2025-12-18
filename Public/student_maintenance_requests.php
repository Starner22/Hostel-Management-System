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


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_request'])) {
    $request_id =($_POST['request_id']);
    
    $sql_delete = "DELETE FROM MaintenanceRequest WHERE Request_ID = '$request_id' AND Student_ID = '$student_id' AND (Status = 'Open' OR Status = 'Pending')";

    if ($conn->query($sql_delete) === TRUE) {
        if ($conn->affected_rows > 0) {
            $message = "Maintenance request deleted successfully!";
            $message_type = "success";
        } else {
            $message = "Could not delete request. It may have already been processed.";
            $message_type = "error";
        }
    } else {
        $message = "Error deleting maintenance request: " . $conn->error;
        $message_type = "error";
    }
}

$sql_requests = "SELECT Request_ID, Description, RequestDate, Status FROM MaintenanceRequest WHERE Student_ID = '$student_id' ORDER BY RequestDate DESC";
$result_requests = $conn->query($sql_requests);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance Requests</title>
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
        <h1>Maintenance Requests</h1>
        <a href="http://localhost/hms/Public/student_create_maintenance_requests.php" class="create-btn">Create New Request</a>

        <?php if ($result_requests->num_rows > 0): ?>
            <table class="request-table">
                <thead>
                    <tr>
                        <th>Request ID</th>
                        <th>Description</th>
                        <th>Request Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result_requests->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo ($row['Request_ID']); ?></td>
                            <td><?php echo ($row['Description']); ?></td>
                            <td><?php echo ($row['RequestDate']); ?></td>
                            <td>
                                <?php
                                    $status_class = '';
                                    switch ($row['Status']) {
                                        case 'Pending':
                                            $status_class = 'status-pending';
                                            break;
                                        case 'In Progress':
                                            $status_class = 'status-in-progress';
                                            break;
                                        case 'Completed':
                                            $status_class = 'status-completed';
                                            break;
                                    }
                                ?>
                                <span class="<?php echo $status_class; ?>"><?php echo ($row['Status']); ?></span>
                            </td>
                            <td>
                                <?php if ($row['Status'] == 'Open' || $row['Status'] == 'Pending'): ?>
                                    <a href="http://localhost/hms/Public/student_edit_maintenance_request.php?request_id=<?php echo ($row['Request_ID']); ?>" class="edit-btn">Edit</a>
                                    <form method="post" action="student_maintenance_requests.php" style="display:inline;">
                                        <input type="hidden" name="request_id" value="<?php echo ($row['Request_ID']); ?>">
                                        <button type="submit" name="delete_request" class="delete-btn">Delete</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No maintenance requests found.</p>
        <?php endif; ?>

    </div>

</body>
</html>
