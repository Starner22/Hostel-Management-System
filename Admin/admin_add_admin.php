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
    $name = ($_POST['name']);
    $email = ($_POST['email']);
    $PhoneNo = ($_POST['PhoneNo']);
    $password = ($_POST['password']);
    $check_sql = "SELECT Staff_ID FROM Staff WHERE Email = '$email'";
    $check_result = $conn->query($check_sql);
    if ($check_result->num_rows > 0) {
        $error_message = "An account with this email already exists.";
    } else {
        $insert_sql = "INSERT INTO Staff (Name, Email, PhoneNo, Password, Role) VALUES ('$name', '$email', '$PhoneNo', '$password', 'Admin')";
        
        if ($conn->query($insert_sql) === TRUE) {
            $success_message = "New admin account created successfully!";
            $_POST = array();
        } else {
            $error_message = "Error: " . $insert_sql . "<br>" . $conn->error;
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Admin</title>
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
        <h1>Add New Admin</h1>
        <?php if (!empty($success_message)): ?>
            <p class="message success"><?php echo ($success_message); ?></p>
        <?php endif; ?>
        <?php if (!empty($error_message)): ?>
            <p class="message error"><?php echo ($error_message); ?></p>
        <?php endif; ?>
        <form action="<?php echo ($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" value="<?php echo isset($_POST['name']) ? ($_POST['name']) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?php echo isset($_POST['email']) ? ($_POST['email']) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="PhoneNo">Phone:</label>
                <input type="tel" id="PhoneNo" name="PhoneNo" value="<?php  echo isset($_POST['PhoneNo']) ? ($_POST['PhoneNo']) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="submit-btn">Add Admin</button>
            <a href="http://localhost/hms/Admin/admin_view_admin.php" class="submit-btn" style="text-align: center; margin-top: 10px; background-color: #6c757d;">Back to Admin List</a>
    </div>
</body>
</html>
