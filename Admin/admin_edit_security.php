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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $staff_id = $_POST['staff_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $shift_timing = $_POST['shift_timing'];

    $ok1 = $conn->query("UPDATE Staff SET Name='$name', Email='$email', PhoneNo='$phone' WHERE Staff_ID='$staff_id'");
    $ok2 = $conn->query("UPDATE Security SET ShiftTiming='$shift_timing' WHERE Staff_ID='$staff_id'");

    if ($ok1 && $ok2) {
        $success_message = "Security staff updated!";
    } else {
        $error_message = "Update failed.";
    }
}

// Load data
if (isset($_GET['id'])) {
    $staff_id = $_GET['id'];
    $sql = "SELECT s.Staff_ID, s.Name, s.Email, s.PhoneNo, sec.ShiftTiming
            FROM Staff s JOIN Security sec ON s.Staff_ID = sec.Staff_ID
            WHERE s.Staff_ID='$staff_id'";
    $row = $conn->query($sql)->fetch_assoc();
    if ($row) {
        $name = $row['Name'];
        $email = $row['Email'];
        $phone = $row['PhoneNo'];
        $shift_timing = $row['ShiftTiming'];
    } else {
        $error_message = "Security not found.";
    }
}


$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Security</title>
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
        <h1>Edit Security Details</h1>
        <?php if (!empty($success_message)): ?>
            <p class="message success"><?php echo ($success_message); ?></p>
        <?php endif; ?>
        <?php if (!empty($error_message)): ?>
            <p class="message error"><?php echo ($error_message); ?></p>
        <?php endif; ?>

        <?php if (!empty($staff_id) && empty($error_message)): ?>
            <div class="form-container">
                <form action="admin_edit_security.php" method="post">
                    <!-- Hidden input to pass the staff ID -->
                    <input type="hidden" name="staff_id" value="<?php echo ($staff_id); ?>">

                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" value="<?php echo ($name); ?>" required>
                    
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" value="<?php echo ($email); ?>" required>
                    
                    <label for="phone">Phone Number:</label>
                    <input type="tel" id="phone" name="phone" value="<?php echo ($phone); ?>" required>
                    
                    <label for="shift_timing">Shift Timing:</label>
                    <input type="text" id="shift_timing" name="shift_timing" value="<?php echo ($shift_timing); ?>" required>

                    <button type="submit">Update Details</button>
                </form>
            </div>
        <?php endif; ?>
        <a href="admin_view_staff.php" class="back-link">&larr; Back to Staff List</a>
    </div>
</body>
</html>
