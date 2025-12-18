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
$admin_id = $_SESSION['user_id'];

$admin_name = "Admin";
$student_count = 0;
$hostel_count = 0;
$room_count = 0;
$free_room_count = 0;
$staff_count = 0;
$request_count = 0;

$sql_admin = "SELECT Name FROM Staff WHERE Staff_ID = '$admin_id'";
$result_admin = $conn->query($sql_admin);
if ($result_admin && $result_admin->num_rows > 0) {
    $row = $result_admin->fetch_assoc();
    $admin_name = ($row['Name']);
}

$sql_students = "SELECT COUNT(*) AS student_count FROM Student";
$result_students = $conn->query($sql_students);
if ($result_students) {
    $student_count = $result_students->fetch_assoc()['student_count'];
}

$sql_hostels = "SELECT COUNT(*) AS hostel_count FROM Hostel";
$result_hostels = $conn->query($sql_hostels);
if ($result_hostels) {
    $hostel_count = $result_hostels->fetch_assoc()['hostel_count'];
}

$sql_rooms = "SELECT COUNT(*) AS room_count FROM Room";
$result_rooms = $conn->query($sql_rooms);
if ($result_rooms) {
    $room_count = $result_rooms->fetch_assoc()['room_count'];
}

$sql_staff = "SELECT COUNT(*) AS staff_count FROM Staff";
$result_staff = $conn->query($sql_staff);
if ($result_staff) {
    $staff_count = $result_staff->fetch_assoc()['staff_count'];
}

$sql_requests = "SELECT COUNT(*) AS request_count FROM MaintenanceRequest WHERE Status IN ('Open', 'Pending')";
$result_requests = $conn->query($sql_requests);
if ($result_requests) {
    $request_count = $result_requests->fetch_assoc()['request_count'];
}

// A room is free if no student is currently assigned to it.
$sql_free_rooms = "SELECT COUNT(Room.Room_ID) AS free_room_count FROM Room LEFT JOIN Student ON Room.Room_ID = Student.Room_ID WHERE Student.Room_ID IS NULL";
$result_free_rooms = $conn->query($sql_free_rooms);
if ($result_free_rooms) {
    $free_room_count = $result_free_rooms->fetch_assoc()['free_room_count'];
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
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

    <div class="dashboard-container">
        <div class="dashboard-header">
            <h1>Welcome, <?php echo ($admin_name); ?>!</h1>
        </div>
        
        <!-- Row 1: Students & Pending Requests -->
        <div class="stats-row">
            <div class="stat-box">
                <h3>Total Students</h3>
                <p><?php echo ($student_count); ?></p>
            </div>
            <div class="stat-box">
                <h3>Pending Requests</h3>
                <p><?php echo ($request_count); ?></p>
            </div>
        </div>

        <!-- Row 2: Hostels -->
        <div class="stats-row">
            <div class="stat-box">
                <h3>Total Hostels</h3>
                <p><?php echo ($hostel_count); ?></p>
            </div>
            <div class="stat-box">
                <h3>Total Rooms</h3>
                <p><?php echo ($room_count); ?></p>
            </div>
            <div class="stat-box">
                <h3>Free Rooms</h3>
                <p><?php echo ($free_room_count); ?></p>
            </div>
        </div>
        
        <!-- Row 3: Total Staff -->
        <div class="stats-row">
            <div class="stat-box">
                <h3>Total Staff</h3>
                <p><?php echo ($staff_count); ?></p>
            </div>
        </div>
    </div>
</body>
</html>
