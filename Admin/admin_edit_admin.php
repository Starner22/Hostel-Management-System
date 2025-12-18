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
$admin_data = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $staff_id = $_POST['staff_id'];
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $phone_no = $_POST['PhoneNo'];
    $password = $_POST['password'];

    // Check if the new email already exists for another admin (excluding current one)
    $check_email_sql = "SELECT Staff_ID FROM Staff 
                        WHERE Email = '$email' AND Staff_ID != $staff_id";
    $check_email_result = $conn->query($check_email_sql);

    if ($check_email_result && $check_email_result->num_rows > 0) {
        $error_message = "An account with this email already exists.";
    } else {
        // Update Staff table
        $update_sql = "UPDATE Staff 
                       SET Name = '$name', Email = '$email', PhoneNo = '$phone_no', Password = '$password' 
                       WHERE Staff_ID = $staff_id AND Role = 'Admin'";

        if ($conn->query($update_sql) === TRUE) {
            $success_message = "Admin account updated successfully!";
            header("Location: http://localhost/hms/Admin/admin_view_admin.php");
            exit();
        } else {
            $error_message = "Error updating record: " . $conn->error;
        }
    }
}

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $staff_id = $_GET['id'];

    $fetch_sql = "SELECT Staff_ID, Name, Email, PhoneNo, Password 
                  FROM Staff 
                  WHERE Staff_ID = $staff_id AND Role = 'Admin'";
    $result = $conn->query($fetch_sql);

    if ($result && $result->num_rows > 0) {
        $admin_data = $result->fetch_assoc();
    } else {
        $error_message = "No admin found with that ID.";
    }
} else {
    $error_message = "No admin ID provided.";
}

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Admin</title>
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
    
    <div class="form-container">
        <h1>Edit Admin Account</h1>
        <?php if (!empty($success_message)): ?>
            <p class="message success"><?php echo ($success_message); ?></p>
        <?php endif; ?>
        <?php if (!empty($error_message)): ?>
            <p class="message error"><?php echo ($error_message); ?></p>
        <?php endif; ?>

        <?php if ($admin_data): ?>
        <form action="<?php echo ($_SERVER["PHP_SELF"]); ?>" method="post">
            <input type="hidden" name="staff_id" value="<?php echo ($admin_data['Staff_ID']); ?>">

            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" value="<?php echo ($admin_data['Name']); ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?php echo ($admin_data['Email']); ?>" required>
            </div>
            <div class="form-group">
                <label for="PhoneNo">Phone:</label>
                <input type="tel" id="PhoneNo" name="PhoneNo" value="<?php echo ($admin_data['PhoneNo']); ?>" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" value="<?php echo ($admin_data['Password']); ?>" required>
            </div>
            <button type="submit" class="submit-btn">Update Admin</button>
            <a href="http://localhost/hms/Admin/admin_view_admin.php" class="submit-btn admin-btn" style="text-align: center; margin-top: 10px; background-color: #6c757d;">Back to Admin List</a>
        </form>
        <?php endif; ?>
    </div>
</body>
</html>
