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

$sql_admins = "SELECT Staff_ID, Name, Email, PhoneNo, Role FROM Staff WHERE Role = 'Admin' ORDER BY Name ASC";
$result_admins = $conn->query($sql_admins);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Admins</title>
    <link rel="stylesheet" href="http://localhost/hms/Styles/admin_dashboard.css">
    <style>
        
    </style>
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

    <div class="dashboard-container">
        <h1>Manage Admins</h1>
        
        <a href="http://localhost/hms/Admin/admin_add_admin.php" class="add-btn">Add New Admin</a>

        <div class="table-container">
            <?php if ($result_admins->num_rows > 0): ?>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $result_admins->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo ($row['Staff_ID']); ?></td>
                                <td><?php echo ($row['Name']); ?></td>
                                <td><?php echo ($row['Email']); ?></td>
                                <td><?php echo ($row['PhoneNo']); ?></td>
                                <td>
                                    <a href="http://localhost/hms/Admin/admin_edit_admin.php?id=<?php echo ($row['Staff_ID']); ?>" class="edit-btn">Edit</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No admin records found.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
