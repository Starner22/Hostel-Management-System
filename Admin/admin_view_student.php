<?php
session_start();

$conn = new mysqli("localhost", "root", "", "hms");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: http://localhost/hms/Login/login_admin.php");
    exit();
}

$success_message = "";
$error_message = "";

if (isset($_GET['delete_id']) && !empty($_GET['delete_id'])) {
    $student_id = ($_GET['delete_id']);

    $delete_sql = "DELETE FROM Student WHERE Student_ID = " . $student_id;
    
    if ($conn->query($delete_sql) === TRUE) {
        $success_message = "Student record deleted successfully!";
    } else {
        $error_message = "Error deleting record: " . $conn->error;
    }
}

$sql = "SELECT Student_ID, First_name, Last_name, Email, Phone, Address FROM Student";
$result = $conn->query($sql);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Students</title>
    <link rel="stylesheet" href="http://localhost/hms/Styles/admin_dashboard.css">
</head>
<body>
    <header class="navbar">
        <div class="container">
            <div class="logo-container">
                <a href="http://localhost/hms/Admin/admin_dashboard.php" id="project-title">
                    Hostel Management System
                </a>
            </div>
            <nav>
                <ul>
                    <a href="http://localhost/hms/Admin/admin_view_admin.php">Admins</a>
                    <a href="http://localhost/hms/Admin/admin_view_student.php">Students</a>
                    <a href="http://localhost/hms/Admin/admin_assign_room.php">Assign Students</a>
                    <a href="http://localhost/hms/Admin/admin_view_hostel.php">Hostels</a>
                    <a href="http://localhost/hms/Admin/admin_view_complaints.php">Complaints</a>
                    <a href="http://localhost/hms/Admin//admin_view_maintenance_request.php">Maintenance Requests</a>
                    <a href="http://localhost/hms/Admin/admin_view_staff.php">Staffs</a>
                    <a href="http://localhost/hms/Login/logout.php">Logout</a>
                </ul>
            </nav>
        </div>
    </header>
    
    <div class="main-content">
        <h1>Students List</h1>
        <?php if (!empty($success_message)): ?>
            <p class="message success"><?php echo ($success_message); ?></p>
        <?php endif; ?>
        <?php if (!empty($error_message)): ?>
            <p class="message error"><?php echo ($error_message); ?></p>
        <?php endif; ?>

        <?php if ($result->num_rows > 0): ?>
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone No.</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo ($row['Student_ID']); ?></td>
                                <td><?php echo ($row['First_name'] . ' ' . $row['Last_name']); ?></td>
                                <td><?php echo ($row['Email']); ?></td>
                                <td><?php echo ($row['Phone']); ?></td>
                                <td>
                                    <a href="?delete_id=<?php echo ($row['Student_ID']); ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this student?');">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p>No student records found.</p>
        <?php endif; ?>
    </div>
</body>
</html>
