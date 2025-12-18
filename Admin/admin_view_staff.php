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

if (isset($_GET['delete_id']) && isset($_GET['role'])) {
    $staff_id = $_GET['delete_id'];
    $role     = $_GET['role'];

    if ($role == 'Cleaner') {
        $conn->query("DELETE FROM Cleaner WHERE Staff_ID = $staff_id");
    } elseif ($role == 'Security') {
        $conn->query("DELETE FROM Security WHERE Staff_ID = $staff_id");
    } elseif ($role == 'Warden') {
        $conn->query("DELETE FROM Warden WHERE Staff_ID = $staff_id");
    }

    if ($conn->query("DELETE FROM Staff WHERE Staff_ID = $staff_id") === TRUE) {
        $success_message = "Staff member deleted successfully!";
        header("Location: admin_view_staff.php");
        exit();
    } else {
        $error_message = "Error deleting staff: " . $conn->error;
    }
}

$cleaners_list = $conn->query("SELECT s.Staff_ID, s.Name, s.PhoneNo, s.Email, c.AreaAssigned 
                               FROM Staff s
                               INNER JOIN Cleaner c ON s.Staff_ID = c.Staff_ID");

$security_list = $conn->query("SELECT s.Staff_ID, s.Name, s.PhoneNo, s.Email, se.ShiftTiming 
                               FROM Staff s
                               INNER JOIN Security se ON s.Staff_ID = se.Staff_ID");

$wardens_list = $conn->query("SELECT s.Staff_ID, s.Name, s.PhoneNo, s.Email, w.OfficeNo 
                              FROM Staff s
                              INNER JOIN Warden w ON s.Staff_ID = w.Staff_ID");

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Staff</title>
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
        <h1>Manage Staff</h1>
        <?php if (!empty($success_message)): ?>
            <p class="message success"><?php echo ($success_message); ?></p>
        <?php endif; ?>
        <?php if (!empty($error_message)): ?>
            <p class="message error"><?php echo ($error_message); ?></p>
        <?php endif; ?>

        <div class="add-buttons-container">
            <a href="http://localhost/hms/Admin/admin_add_cleaner.php">Add Cleaner</a>
            <a href="http://localhost/hms/Admin/admin_add_security.php">Add Security</a>
            <a href="http://localhost/hms/Admin/admin_add_warden.php">Add Warden</a>
        </div>

        <div class="table-container">
            <h2>Cleaners</h2>
            <?php if ($cleaners_list->num_rows > 0): ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Area Assigned</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $cleaners_list->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo ($row['Staff_ID']); ?></td>
                                <td><?php echo ($row['Name']); ?></td>
                                <td><?php echo ($row['PhoneNo']); ?></td>
                                <td><?php echo ($row['Email']); ?></td>
                                <td><?php echo ($row['AreaAssigned']); ?></td>
                                <td>
                                    <a href="http://localhost/hms/Admin/admin_edit_cleaner.php?id=<?php echo ($row['Staff_ID']); ?>&role=Cleaner" class="action-btn edit-btn">Edit</a>
                                    <a href="?delete_id=<?php echo ($row['Staff_ID']); ?>&role=Cleaner" class="action-btn delete-btn" onclick="return confirm('Are you sure you want to delete this staff member? This will remove all associated data.');">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No cleaners found.</p>
            <?php endif; ?>
        </div>

        <div class="table-container">
            <h2>Security</h2>
            <?php if ($security_list->num_rows > 0): ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Shift Timing</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $security_list->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo ($row['Staff_ID']); ?></td>
                                <td><?php echo ($row['Name']); ?></td>
                                <td><?php echo ($row['PhoneNo']); ?></td>
                                <td><?php echo ($row['Email']); ?></td>
                                <td><?php echo ($row['ShiftTiming']); ?></td>
                                <td>
                                    <a href="http://localhost/hms/Admin/admin_edit_security.php?id=<?php echo ($row['Staff_ID']); ?>&role=Security" class="action-btn edit-btn">Edit</a>
                                    <a href="?delete_id=<?php echo ($row['Staff_ID']); ?>&role=Security" class="action-btn delete-btn" onclick="return confirm('Are you sure you want to delete this staff member? This will remove all associated data.');">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No security staff found.</p>
            <?php endif; ?>
        </div>
        
        <div class="table-container">
            <h2>Wardens</h2>
            <?php if ($wardens_list->num_rows > 0): ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Office No</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $wardens_list->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo ($row['Staff_ID']); ?></td>
                                <td><?php echo ($row['Name']); ?></td>
                                <td><?php echo ($row['PhoneNo']); ?></td>
                                <td><?php echo ($row['Email']); ?></td>
                                <td><?php echo ($row['OfficeNo']); ?></td>
                                <td>
                                    <a href="http://localhost/hms/Admin/admin_edit_warden.php?id=<?php echo ($row['Staff_ID']); ?>&role=Warden" class="action-btn edit-btn">Edit</a>
                                    <a href="?delete_id=<?php echo ($row['Staff_ID']); ?>&role=Warden" class="action-btn delete-btn" onclick="return confirm('Are you sure you want to delete this staff member? This will remove all associated data.');">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No wardens found.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
