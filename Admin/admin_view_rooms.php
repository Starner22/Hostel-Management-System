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
$hostel_id = null;
$hostel_name = "Hostel";

// Get the hostel_id from the URL
if (isset($_GET['hostel_id']) && !empty($_GET['hostel_id'])) {
    $hostel_id = $conn->real_escape_string($_GET['hostel_id']);

    // Fetch the hostel name for the page title
    $hostel_name_sql = "SELECT Name FROM Hostel WHERE Hostel_ID = '$hostel_id'";
    $hostel_name_result = $conn->query($hostel_name_sql);
    if ($hostel_name_result && $hostel_name_result->num_rows > 0) {
        $hostel_row = $hostel_name_result->fetch_assoc();
        $hostel_name = $hostel_row['Name'];
    }
} else {
    $error_message = "No hostel ID provided. Please go back and select a hostel.";
}

// Handle DELETE request
if (isset($_GET['delete_id']) && !empty($_GET['delete_id']) && isset($hostel_id)) {
    $room_id = $conn->real_escape_string($_GET['delete_id']);

    // Start a transaction for a more reliable deletion process
    $conn->begin_transaction();

    try {
        // First, set the Room_ID to NULL for any students in this room
        $update_students_sql = "UPDATE Student SET Room_ID = NULL WHERE Room_ID = '$room_id'";
        if (!$conn->query($update_students_sql)) {
            throw new Exception("Error updating students: " . $conn->error);
        }

        // Then, delete the room
        $delete_room_sql = "DELETE FROM Room WHERE Room_ID = '$room_id' AND Hostel_ID = '$hostel_id'";
        if ($conn->query($delete_room_sql) === FALSE) {
            throw new Exception("Error deleting room: " . $conn->error);
        }

        $conn->commit();
        $success_message = "Room and any associated student data deleted successfully!";
        // Redirect to clear the query parameters from the URL
        header("Location: admin_view_rooms.php?hostel_id=$hostel_id");
        exit();
    } catch (Exception $e) {
        $conn->rollback();
        $error_message = $e->getMessage();
    }
}

$rooms_list = null;
if ($hostel_id) {
    // Fetch all rooms for the given hostel, along with the count of students
    $rooms_list_sql = "SELECT 
                        r.Room_ID,
                        r.RoomNumber,
                        r.RoomType,
                        r.Capacity,
                        r.DailyRate,
                        COUNT(s.Student_ID) AS CurrentOccupancy
                    FROM Room r
                    LEFT JOIN Student s ON r.Room_ID = s.Room_ID
                    WHERE r.Hostel_ID = '$hostel_id'
                    GROUP BY r.Room_ID
                    ORDER BY r.RoomNumber ASC";

    $rooms_list = $conn->query($rooms_list_sql);
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Rooms for <?php echo htmlspecialchars($hostel_name); ?></title>
    <link rel="stylesheet" href="http://localhost/hms/Styles/admin_dashboard.css">
    <style>
        .edit-btn {
            background-color: #ffc107;
            color: white;
        }
        
        .view-details-btn {
            background-color: #17a2b8;
            color: white;
        }

        .delete-btn {
            background-color: #dc3545;
            color: white;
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
        <h1>Manage Rooms for <?php echo htmlspecialchars($hostel_name); ?></h1>
        <?php if (!empty($success_message)): ?>
            <p class="message success"><?php echo htmlspecialchars($success_message); ?></p>
        <?php endif; ?>
        <?php if (!empty($error_message)): ?>
            <p class="message error"><?php echo htmlspecialchars($error_message); ?></p>
        <?php endif; ?>

        <?php if ($hostel_id): ?>
        <div class="add-button-container">
            <a href="admin_add_room.php?hostel_id=<?php echo htmlspecialchars($hostel_id); ?>">Add New Room to <?php echo htmlspecialchars($hostel_name); ?></a>
        </div>

        <div class="table-container">
            <?php if ($rooms_list && $rooms_list->num_rows > 0): ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Room Number</th>
                            <th>Room Type</th>
                            <th>Capacity</th>
                            <th>Current Occupancy</th>
                            <th>Daily Rate</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $rooms_list->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['Room_ID']); ?></td>
                                <td><?php echo htmlspecialchars($row['RoomNumber']); ?></td>
                                <td><?php echo htmlspecialchars($row['RoomType']); ?></td>
                                <td><?php echo htmlspecialchars($row['Capacity']); ?></td>
                                <td><?php echo htmlspecialchars($row['CurrentOccupancy']); ?></td>
                                <td><?php echo htmlspecialchars($row['DailyRate']); ?></td>
                                <td>
                                    <a href="admin_edit_room.php?id=<?php echo htmlspecialchars($row['Room_ID']); ?>" class="action-btn edit-btn">Edit</a>
                                    <a href="admin_view_room_details.php?id=<?php echo htmlspecialchars($row['Room_ID']); ?>" class="action-btn view-details-btn">View Details</a>
                                    <a href="?hostel_id=<?php echo htmlspecialchars($hostel_id); ?>&delete_id=<?php echo htmlspecialchars($row['Room_ID']); ?>" class="action-btn delete-btn" onclick="return confirm('Are you sure you want to delete this room? This will unassign any students and cannot be undone.');">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="text-align: center;">No rooms found for this hostel.</p>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
