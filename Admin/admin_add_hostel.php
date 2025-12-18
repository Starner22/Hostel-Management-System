<?php
session_start();

// --- DATABASE CONNECTION ---
// Update these variables with your actual database credentials.
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hms";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection and stop the script if it fails
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// --- END OF DATABASE CONNECTION ---

// Check if the user is an admin; otherwise, redirect to the login page
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: http://localhost/hms/Login/login_admin.php");
    exit();
}

$success_message = "";
$error_message = "";

// Handle POST request to add a new hostel
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get and sanitize user input
    $name = $conn->real_escape_string($_POST['name']);
    $location = $conn->real_escape_string($_POST['location']);
    $total_fee = $conn->real_escape_string($_POST['total_fee']);
    
    // Validate input (simple check for empty fields)
    if (empty($name) || empty($location) || empty($total_fee)) {
        $error_message = "All fields are required.";
    } else {
        // SQL query to insert a new hostel
        $sql = "INSERT INTO Hostel (Name, Location, TotalFee) VALUES ('$name', '$location', '$total_fee')";
        
        if ($conn->query($sql) === TRUE) {
            $success_message = "New hostel added successfully!";
            // Optional: Redirect back to the hostel list page after a successful add
            header("Location: admin_view_hostel.php?status=add_success");
            exit();
        } else {
            $error_message = "Error adding hostel: " . $conn->error;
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
    <title>Add New Hostel</title>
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
        <h1>Add New Hostel</h1>
        <?php if (!empty($success_message)): ?>
            <p class="message success"><?php echo htmlspecialchars($success_message); ?></p>
        <?php endif; ?>
        <?php if (!empty($error_message)): ?>
            <p class="message error"><?php echo htmlspecialchars($error_message); ?></p>
        <?php endif; ?>
        <div class="form-container">
            <form action="admin_add_hostel.php" method="post" class="hostel-form">
                <label for="name">Hostel Name:</label>
                <input type="text" id="name" name="name" required>
                
                <label for="location">Location:</label>
                <input type="text" id="location" name="location" required>
                
                <label for="total_fee">Total Fee:</label>
                <input type="number" step="0.01" id="total_fee" name="total_fee" required>
                
                <button type="submit" class="submit-btn">Add Hostel</button>
            </form>
        </div>
    </div>
</body>
</html>
