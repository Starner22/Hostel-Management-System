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

$hostel_details = null;
$error_message = "";
$success_message = "";

// Handle POST request to update the hostel details
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get and sanitize user input, including the hidden Hostel_ID
    $hostel_id = $conn->real_escape_string($_POST['hostel_id']);
    $name = $conn->real_escape_string($_POST['name']);
    $location = $conn->real_escape_string($_POST['location']);
    $total_fee = $conn->real_escape_string($_POST['total_fee']);
    
    // Validate input (simple check for empty fields)
    if (empty($name) || empty($location) || empty($total_fee)) {
        $error_message = "All fields are required.";
    } else {
        // SQL query to update the hostel
        $sql = "UPDATE Hostel SET Name = '$name', Location = '$location', TotalFee = '$total_fee' WHERE Hostel_ID = '$hostel_id'";
        
        if ($conn->query($sql) === TRUE) {
            $success_message = "Hostel updated successfully!";
            // Redirect back to the view page to see the updated list
            header("Location: admin_view_hostel.php?status=update_success");
            exit();
        } else {
            $error_message = "Error updating hostel: " . $conn->error;
        }
    }
}

// Handle GET request to fetch the existing hostel details
// This is what happens when the page is first loaded from the "Edit" button
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $hostel_id = $conn->real_escape_string($_GET['id']);
    $sql = "SELECT * FROM Hostel WHERE Hostel_ID = '$hostel_id'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $hostel_details = $result->fetch_assoc();
    } else {
        $error_message = "No hostel found with that ID.";
    }
} else {
    $error_message = "Invalid hostel ID provided.";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Hostel</title>
    <link rel="stylesheet" href="http://localhost/hms/Styles/admin_dashboard.css">
    <style>
        .main-content {
            padding: 20px;
            max-width: 600px;
            margin: 20px auto;
            background-color: #f9f9f9;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #333;
        }

        .message {
            padding: 10px;
            margin: 10px 0;
            border-radius: 4px;
            text-align: center;
        }

        .message.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .message.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .form-container {
            padding: 20px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .hostel-form {
            display: flex;
            flex-direction: column;
        }

        .hostel-form label {
            font-weight: bold;
            margin-top: 15px;
            margin-bottom: 5px;
            color: #555;
        }

        .hostel-form input {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 1rem;
        }

        .submit-btn {
            padding: 12px;
            margin-top: 25px;
            border: none;
            border-radius: 4px;
            background-color: #007bff;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .submit-btn:hover {
            background-color: #0056b3;
        }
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

    <div class="main-content">
        <h1>Edit Hostel Details</h1>
        <?php if (!empty($success_message)): ?>
            <p class="message success"><?php echo htmlspecialchars($success_message); ?></p>
        <?php endif; ?>
        <?php if (!empty($error_message)): ?>
            <p class="message error"><?php echo htmlspecialchars($error_message); ?></p>
        <?php endif; ?>

        <?php if ($hostel_details): ?>
        <div class="form-container">
            <form action="admin_edit_hostel.php" method="post" class="hostel-form">
                <input type="hidden" name="hostel_id" value="<?php echo htmlspecialchars($hostel_details['Hostel_ID']); ?>">
                
                <label for="name">Hostel Name:</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($hostel_details['Name']); ?>" required>
                
                <label for="location">Location:</label>
                <input type="text" id="location" name="location" value="<?php echo htmlspecialchars($hostel_details['Location']); ?>" required>
                
                <label for="total_fee">Total Fee:</label>
                <input type="number" step="0.01" id="total_fee" name="total_fee" value="<?php echo htmlspecialchars($hostel_details['TotalFee']); ?>" required>
                
                <button type="submit" class="submit-btn">Update Hostel</button>
            </form>
        </div>
        <?php endif; ?>
        <p style="text-align: center; margin-top: 20px;"><a href="admin_view_hostel.php" class="back-link">Back to Hostel List</a></p>
    </div>
</body>
</html>
