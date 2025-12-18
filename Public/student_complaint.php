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


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_complaint'])) {
    $complaint_id = ($_POST['complaint_id']);
    
    $sql_delete = "DELETE FROM Complaint WHERE Complaint_ID = '$complaint_id' AND Student_ID = '$student_id'";

    if ($conn->query($sql_delete) === TRUE) {
        $message = "Complaint deleted successfully!";
        $message_type = "success";
    } else {
        $message = "Error deleting complaint: " . $conn->error;
        $message_type = "error";
    }
}

$sql_complaints = "SELECT Complaint_ID, ComplaintDate, Description FROM Complaint WHERE Student_ID = '$student_id' ORDER BY ComplaintDate DESC";
$result_complaints = $conn->query($sql_complaints);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Complaints</title>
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
        <h1>My Complaints</h1>
        <a href="http://localhost/hms/Public/student_file_complaint.php" class="create2-btn">File a New Complaint</a>
        
        <?php if ($result_complaints->num_rows > 0): ?>
            <table class="complaint-table">
                <thead>
                    <tr>
                        <th>Complaint ID</th>
                        <th>Date Filed</th>
                        <th>Description</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result_complaints->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo ($row['Complaint_ID']); ?></td>
                            <td><?php echo ($row['ComplaintDate']); ?></td>
                            <td><?php echo ($row['Description']); ?></td>
                            <td>
                                <a href="http://localhost/hms/Public/student_edit_complaint.php?complaint_id=<?php echo ($row['Complaint_ID']); ?>" class="edit-btn">Edit</a>
                                <form method="post" action="http://localhost/hms/Public/student_complaint.php" style="display:inline;">
                                    <input type="hidden" name="complaint_id" value="<?php echo ($row['Complaint_ID']); ?>">
                                    <button type="submit" name="delete_complaint" class="delete-btn">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>You have not filed any complaints yet.</p>
        <?php endif; ?>

    </div>

</body>
</html>
