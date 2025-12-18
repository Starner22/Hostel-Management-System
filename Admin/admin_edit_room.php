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
$room_data = null;
$hostel_id = null;

// Get the room ID from the URL
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $room_id = $conn->real_escape_string($_GET['id']);
    
    // Fetch the current room details and its parent hostel's ID
    $sql = "SELECT * FROM Room WHERE Room_ID = '$room_id'";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $room_data = $result->fetch_assoc();
        $hostel_id = $room_data['Hostel_ID'];
    } else {
        $error_message = "Room not found.";
    }
} else {
    $error_message = "No room ID provided. Cannot edit a room.";
}

// Handle POST request to update the room
if ($_SERVER["REQUEST_METHOD"] == "POST" && $room_data) {
    // Get and sanitize user input
    $room_number = $conn->real_escape_string($_POST['room_number']);
    $room_type = $conn->real_escape_string($_POST['room_type']);
    $capacity = $conn->real_escape_string($_POST['capacity']);
    $daily_rate = $conn->real_escape_string($_POST['daily_rate']);
    
    // Validate input (simple check for empty fields)
    if (empty($room_number) || empty($room_type) || empty($capacity) || empty($daily_rate)) {
        $error_message = "All fields are required.";
    } else {
        // SQL query to update the room's details
        $sql = "UPDATE Room SET 
                    RoomNumber = '$room_number', 
                    RoomType = '$room_type', 
                    Capacity = '$capacity', 
                    DailyRate = '$daily_rate' 
                WHERE Room_ID = '$room_id'";
        
        if ($conn->query($sql) === TRUE) {
            $success_message = "Room updated successfully!";
            // Redirect back to the rooms list for the current hostel
            header("Location: admin_view_rooms.php?hostel_id=$hostel_id&status=edit_success");
            exit();
        } else {
            $error_message = "Error updating room: " . $conn->error;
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
    <title>Edit Room <?php echo $room_data ? htmlspecialchars($room_data['RoomNumber']) : ''; ?></title>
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

        .room-form {
            display: flex;
            flex-direction: column;
        }

        .room-form label {
            font-weight: bold;
            margin-top: 15px;
            margin-bottom: 5px;
            color: #555;
        }

        .room-form input, .room-form select {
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
            background-color: #ffc107;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .submit-btn:hover {
            background-color: #e0a800;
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
        <h1>Edit Room <?php echo $room_data ? htmlspecialchars($room_data['RoomNumber']) : ''; ?></h1>
        <?php if (!empty($success_message)): ?>
            <p class="message success"><?php echo htmlspecialchars($success_message); ?></p>
        <?php endif; ?>
        <?php if (!empty($error_message)): ?>
            <p class="message error"><?php echo htmlspecialchars($error_message); ?></p>
        <?php endif; ?>

        <?php if ($room_data): ?>
        <div class="form-container">
            <form action="admin_edit_room.php?id=<?php echo htmlspecialchars($room_id); ?>" method="post" class="room-form">
                <label for="room_number">Room Number:</label>
                <input type="text" id="room_number" name="room_number" value="<?php echo htmlspecialchars($room_data['RoomNumber']); ?>" required>

                <label for="room_type">Room Type:</label>
                <select id="room_type" name="room_type" required>
                    <option value="Single" <?php echo ($room_data['RoomType'] == 'Single') ? 'selected' : ''; ?>>Single</option>
                    <option value="Double" <?php echo ($room_data['RoomType'] == 'Double') ? 'selected' : ''; ?>>Double</option>
                    <option value="Triple" <?php echo ($room_data['RoomType'] == 'Triple') ? 'selected' : ''; ?>>Triple</option>
                </select>
                
                <label for="capacity">Capacity:</label>
                <input type="number" id="capacity" name="capacity" min="1" value="<?php echo htmlspecialchars($room_data['Capacity']); ?>" required>
                
                <label for="daily_rate">Daily Rate:</label>
                <input type="number" step="0.01" id="daily_rate" name="daily_rate" min="0" value="<?php echo htmlspecialchars($room_data['DailyRate']); ?>" required>
                
                <button type="submit" class="submit-btn">Update Room</button>
            </form>
        </div>
        <p style="text-align: center; margin-top: 20px;"><a href="admin_view_rooms.php?hostel_id=<?php echo htmlspecialchars($hostel_id); ?>" class="back-link">Back to Room List</a></p>
        <?php endif; ?>
    </div>
</body>
</html>
