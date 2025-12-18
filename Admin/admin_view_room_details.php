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

$room_id = null;
$room_number = "Unknown Room";
$hostel_id = null;
$students = [];
$message = "";

// Get the room ID from the URL
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $room_id = $conn->real_escape_string($_GET['id']);
    
    // First, fetch the room's details to get its number and parent hostel ID
    $room_sql = "SELECT RoomNumber, Hostel_ID FROM Room WHERE Room_ID = '$room_id'";
    $room_result = $conn->query($room_sql);

    if ($room_result && $room_result->num_rows > 0) {
        $room_data = $room_result->fetch_assoc();
        $room_number = $room_data['RoomNumber'];
        $hostel_id = $room_data['Hostel_ID'];

        // Now, fetch all students assigned to this specific room
        $students_sql = "SELECT Student_ID, First_name, Email, Phone FROM Student WHERE Room_ID = '$room_id'";
        $students_result = $conn->query($students_sql);
        
        if ($students_result && $students_result->num_rows > 0) {
            while ($row = $students_result->fetch_assoc()) {
                $students[] = $row;
            }
        } else {
            $message = "No students are currently assigned to this room.";
        }
    } else {
        $message = "Room not found or invalid ID.";
    }
} else {
    $message = "No room ID provided. Cannot display details.";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students in Room <?php echo htmlspecialchars($room_number); ?></title>
    <link rel="stylesheet" href="http://localhost/hms/Styles/admin_dashboard.css">
    <style>
        .main-content {
            padding: 20px;
            max-width: 800px;
            margin: 20px auto;
            background-color: #f9f9f9;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #333;
        }

        .table-container {
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f2f2f2;
            color: #555;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #f8f8f8;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .no-records {
            text-align: center;
            color: #666;
            margin-top: 20px;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s ease;
        }

        .back-link:hover {
            color: #0056b3;
            text-decoration: underline;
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
        <h1>Students in Room <?php echo htmlspecialchars($room_number); ?></h1>
        
        <?php if (!empty($message)): ?>
            <p class="no-records"><?php echo htmlspecialchars($message); ?></p>
        <?php else: ?>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($student['Student_ID']); ?></td>
                            <td><?php echo htmlspecialchars($student['First_name']); ?></td>
                            <td><?php echo htmlspecialchars($student['Email']); ?></td>
                            <td><?php echo htmlspecialchars($student['Phone']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>

        <?php if ($hostel_id): ?>
            <a href="admin_view_rooms.php?hostel_id=<?php echo htmlspecialchars($hostel_id); ?>" class="back-link">
                &larr; Back to Room List
            </a>
        <?php endif; ?>
    </div>
</body>
</html>
