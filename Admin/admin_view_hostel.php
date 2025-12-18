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

// Handle DELETE request
if (isset($_GET['delete_id']) && !empty($_GET['delete_id'])) {
    $hostel_id = $conn->real_escape_string($_GET['delete_id']);

    // Start a transaction for a more reliable deletion process
    $conn->begin_transaction();

    try {
        // Find and remove any students from rooms in this hostel
        $room_ids_query = "SELECT Room_ID FROM Room WHERE Hostel_ID = '$hostel_id'";
        $room_ids_result = $conn->query($room_ids_query);
        if ($room_ids_result->num_rows > 0) {
            $room_ids = [];
            while ($row = $room_ids_result->fetch_assoc()) {
                $room_ids[] = $row['Room_ID'];
            }
            $room_ids_str = implode(',', $room_ids);
            
            // Set Room_ID to NULL for all students in this hostel's rooms
            $update_students_sql = "UPDATE Student SET Room_ID = NULL WHERE Room_ID IN ($room_ids_str)";
            if (!$conn->query($update_students_sql)) {
                throw new Exception("Error updating students: " . $conn->error);
            }
        }

        // Then, delete the rooms associated with the hostel
        $delete_rooms_sql = "DELETE FROM Room WHERE Hostel_ID = '$hostel_id'";
        if (!$conn->query($delete_rooms_sql)) {
            throw new Exception("Error deleting rooms: " . $conn->error);
        }

        // Finally, delete the hostel itself
        $delete_hostel_sql = "DELETE FROM Hostel WHERE Hostel_ID = '$hostel_id'";
        if ($conn->query($delete_hostel_sql) === FALSE) {
            throw new Exception("Error deleting hostel: " . $conn->error);
        }

        $conn->commit();
        $success_message = "Hostel and all associated data deleted successfully!";
        // Redirect to clear the query parameters from the URL
        header("Location: admin_view_hostel.php");
        exit();
    } catch (Exception $e) {
        $conn->rollback();
        $error_message = $e->getMessage();
    }
}

// Fetch a list of all hostels
$hostels_list_sql = "SELECT 
                        h.Hostel_ID, 
                        h.Name, 
                        h.Location, 
                        h.TotalFee,
                        COUNT(DISTINCT r.Room_ID) AS TotalRooms,
                        COUNT(DISTINCT s.Student_ID) AS TotalStudents
                    FROM Hostel h
                    LEFT JOIN Room r ON h.Hostel_ID = r.Hostel_ID
                    LEFT JOIN Student s ON r.Room_ID = s.Room_ID
                    GROUP BY h.Hostel_ID
                    ORDER BY h.Hostel_ID ASC";

$hostels_list = $conn->query($hostels_list_sql);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Hostels</title>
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
        <h1>Manage Hostels</h1>
        <?php if (!empty($success_message)): ?>
            <p class="message success"><?php echo htmlspecialchars($success_message); ?></p>
        <?php endif; ?>
        <?php if (!empty($error_message)): ?>
            <p class="message error"><?php echo htmlspecialchars($error_message); ?></p>
        <?php endif; ?>

        <div class="add-button-container">
            <a href="admin_add_hostel.php">Add New Hostel</a>
        </div>

        <div class="table-container">
            <?php if ($hostels_list->num_rows > 0): ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Location</th>
                            <th>Total Fee</th>
                            <th>Total Rooms</th>
                            <th>Total Students</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $hostels_list->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['Hostel_ID']); ?></td>
                                <td><?php echo htmlspecialchars($row['Name']); ?></td>
                                <td><?php echo htmlspecialchars($row['Location']); ?></td>
                                <td><?php echo htmlspecialchars($row['TotalFee']); ?></td>
                                <td><?php echo htmlspecialchars($row['TotalRooms']); ?></td>
                                <td><?php echo htmlspecialchars($row['TotalStudents']); ?></td>
                                <td>
                                    <a href="admin_edit_hostel.php?id=<?php echo htmlspecialchars($row['Hostel_ID']); ?>" class="action-btn edit-btn">Edit</a>
                                    <a href="admin_view_rooms.php?hostel_id=<?php echo htmlspecialchars($row['Hostel_ID']); ?>" class="action-btn view-rooms-btn">View Rooms</a>
                                    <a href="?delete_id=<?php echo htmlspecialchars($row['Hostel_ID']); ?>" class="action-btn delete-btn" onclick="return confirm('Are you sure you want to delete this hostel? This will also delete all rooms and remove students from these rooms.');">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="text-align: center;">No hostels found.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
