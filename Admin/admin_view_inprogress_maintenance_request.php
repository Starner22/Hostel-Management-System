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

if (isset($_GET['completed_id']) && !empty($_GET['completed_id'])) {
    $request_id = ($_GET['completed_id']);

    $update_sql = "UPDATE MaintenanceRequest SET Status = 'Completed' WHERE Request_ID = " . $request_id;
    
    if ($conn->query($update_sql) === TRUE) {
        $success_message = "Request marked as completed successfully!";
        header("Location: admin_view_inprogress_maintenance_request.php");
        exit();
    } else {
        $error_message = "Error updating request: " . $conn->error;
    }
}

$sql = "SELECT mr.Request_ID, mr.Description AS Complaint, s.First_name, s.Last_name, r.RoomNumber, h.Name as H_Name
        FROM MaintenanceRequest mr
        INNER JOIN Student s ON mr.Student_ID = s.Student_ID
        INNER JOIN Room r ON s.Room_ID = r.Room_ID
        INNER JOIN Hostel h ON r.Hostel_ID = h.Hostel_ID
        WHERE mr.Status = 'InProgress'
        ORDER BY mr.Request_ID ASC";
$result = $conn->query($sql);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>In Progress Maintenance Requests</title>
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
        <h1>In Progress Maintenance Requests</h1>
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
                            <th>Request ID</th>
                            <th>Student Name</th>
                            <th>Hostel Name</th>
                            <th>Room No.</th>
                            <th>Request</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo ($row['Request_ID']); ?></td>
                                <td><?php echo ($row['First_name'] . ' ' . $row['Last_name']); ?></td>
                                <td><?php echo $row['H_Name']; ?> </td>
                                <td><?php echo ($row['RoomNumber']); ?></td>
                                <td><?php echo ($row['Complaint']); ?></td>
                                <td>
                                    <a href="?completed_id=<?php echo ($row['Request_ID']); ?>" class="action-btn complete" onclick="return confirm('Mark as Completed? This cannot be undone.');">Complete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p>No in progress maintenance requests found.</p>
        <?php endif; ?>
    </div>
</body>
</html>
