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
    $name         = $_POST['name'];
    $email        = $_POST['email'];
    $password     = $_POST['password'];
    $phoneno      = $_POST['phoneno'];
    $areaassigned = $_POST['areaassigned'];

    // Insert into Staff
    $staff_sql = "INSERT INTO Staff (Name, Email, Password, PhoneNo, Role) 
                  VALUES ('$name', '$email', '$password', '$phoneno', 'Cleaner')";
    if ($conn->query($staff_sql) === TRUE) {
        $staff_id = $conn->insert_id;

        // Insert into Cleaner
        $cleaner_sql = "INSERT INTO Cleaner (Staff_ID, AreaAssigned) 
                        VALUES ($staff_id, '$areaassigned')";
        if ($conn->query($cleaner_sql) === TRUE) {
            $success_message = "New cleaner added successfully!";
        } else {
            $error_message = "Error inserting into Cleaner: " . $conn->error;
        }
    } else {
        $error_message = "Error inserting into Staff: " . $conn->error;
    }
}
?>

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Cleaner</title>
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
        <h1>Add New Cleaner</h1>
        <?php if (!empty($success_message)): ?>
            <p class="message success"><?php echo ($success_message); ?></p>
        <?php endif; ?>
        <?php if (!empty($error_message)): ?>
            <p class="message error"><?php echo ($error_message); ?></p>
        <?php endif; ?>

        <div class="form-container">
            <form action="admin_add_cleaner.php" method="post">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required>
                
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
                
                <label for="password">Password:</label>
                <input type="text" id="password" name="password" required>
                
                <label for="phoneno">Phone Number:</label>
                <input type="tel" id="phoneno" name="phoneno" required>
                
                <label for="areaassigned">Area Assigned:</label>
                <input type="text" id="areaassigned" name="areaassigned" required>

                <button type="submit">Add Cleaner</button>
            </form>
        </div>
        <a href="http://localhost/hms/Admin/admin_view_staff.php" class="back-link">&larr; Back to Staff List</a>
    </div>
</body>
</html>
