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

$message = "";
$message_type = ""; // 'success' or 'error'

// --- HANDLE ROOM ASSIGNMENT (POST REQUEST) ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['assign_student'])) {
    $student_id = $conn->real_escape_string($_POST['student_id']);
    $room_id = $conn->real_escape_string($_POST['room_id']);

    if (!empty($student_id) && !empty($room_id)) {
        // Start a transaction to ensure both updates succeed or fail together
        $conn->begin_transaction();

        try {
            // 1. Update the Student table with the new Room_ID
            $sql_update_student = "UPDATE Student SET Room_ID = '$room_id' WHERE Student_ID = '$student_id'";
            if (!$conn->query($sql_update_student)) {
                throw new Exception($conn->error);
            }

            // 2. Update the Room table, incrementing its occupancy
            $sql_update_room_occupancy = "UPDATE Room SET CurrentOccupancy = CurrentOccupancy + 1 WHERE Room_ID = '$room_id'";
            if (!$conn->query($sql_update_room_occupancy)) {
                throw new Exception($conn->error);
            }

            // If all queries were successful, commit the transaction
            $conn->commit();
            $message = "Student assigned to room successfully!";
            $message_type = "success";
        } catch (Exception $e) {
            // If any query failed, roll back the transaction
            $conn->rollback();
            $message = "Error assigning student to room: " . $e->getMessage();
            $message_type = "error";
        }
    } else {
        $message = "Please select a student and a room.";
        $message_type = "error";
    }
}

// --- HANDLE ROOM REMOVAL (GET REQUEST) ---
if (isset($_GET['remove_student_id'])) {
    $student_id_to_remove = $conn->real_escape_string($_GET['remove_student_id']);

    // Start a transaction for the removal process
    $conn->begin_transaction();

    try {
        // First, get the Room_ID of the student to decrement the occupancy
        $sql_get_room_id = "SELECT Room_ID FROM Student WHERE Student_ID = '$student_id_to_remove'";
        $result_room_id = $conn->query($sql_get_room_id);
        $room_data = $result_room_id->fetch_assoc();
        $old_room_id = $room_data['Room_ID'];

        // 1. Update the Student table, setting Room_ID to NULL
        $sql_update_student = "UPDATE Student SET Room_ID = NULL WHERE Student_ID = '$student_id_to_remove'";
        if (!$conn->query($sql_update_student)) {
            throw new Exception($conn->error);
        }

        // 2. Update the Room table, decrementing its occupancy
        if ($old_room_id) {
            $sql_update_room_occupancy = "UPDATE Room SET CurrentOccupancy = CurrentOccupancy - 1 WHERE Room_ID = '$old_room_id'";
            if (!$conn->query($sql_update_room_occupancy)) {
                throw new Exception($conn->error);
            }
        }
        
        // If all queries were successful, commit the transaction
        $conn->commit();
        $message = "Student removed from room successfully!";
        $message_type = "success";
    } catch (Exception $e) {
        // If any query failed, roll back the transaction
        $conn->rollback();
        $message = "Error removing student: " . $e->getMessage();
        $message_type = "error";
    }

    // Redirect to clear the GET parameter and prevent re-removal on refresh
    header("Location: admin_assign_room.php?message=" . urlencode($message) . "&type=" . $message_type);
    exit();
}

// Check for and display messages from a redirect
if (isset($_GET['message'])) {
    $message = htmlspecialchars($_GET['message']);
    $message_type = htmlspecialchars($_GET['type']);
}

// --- DATA FETCHING FOR FORMS AND TABLES ---
// Fetch all students who are not currently assigned a room
$unassigned_students_sql = "SELECT Student_ID, First_name, Last_name FROM Student WHERE Room_ID IS NULL ORDER BY First_name";
$unassigned_students_result = $conn->query($unassigned_students_sql);

// Fetch all rooms that have available space
$available_rooms_sql = "SELECT Room_ID, RoomNumber, Capacity, CurrentOccupancy FROM Room WHERE CurrentOccupancy < Capacity ORDER BY RoomNumber";
$available_rooms_result = $conn->query($available_rooms_sql);

// Fetch all students who are currently assigned to a room
$assigned_students_sql = "SELECT s.Student_ID, s.First_name, s.Last_name, r.RoomNumber
                        FROM Student s
                        INNER JOIN Room r ON s.Room_ID = r.Room_ID
                        ORDER BY r.RoomNumber, s.First_name";
$assigned_students_result = $conn->query($assigned_students_sql);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assign/Remove Students</title>
    <link rel="stylesheet" href="http://localhost/hms/Styles/admin_dashboard.css">
    <style>
        .main-content {
            padding: 20px;
            max-width: 1200px;
            margin: 20px auto;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .form-section, .table-section {
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        h1, h2 {
            text-align: center;
            color: #333;
        }
        .message {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            text-align: center;
            font-weight: bold;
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
        .assign-form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        .assign-form select {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        .assign-form button {
            background-color: #007bff;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .assign-form button:hover {
            background-color: #0056b3;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        .data-table th, .data-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        .data-table th {
            background-color: #f2f2f2;
            color: #555;
            font-weight: bold;
        }
        .data-table tr:nth-child(even) {
            background-color: #f8f8f8;
        }
        .action-btn {
            background-color: #dc3545;
            color: white;
            padding: 8px 12px;
            text-decoration: none;
            border-radius: 4px;
            transition: background-color 0.3s ease;
        }
        .action-btn:hover {
            background-color: #c82333;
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
        <h1>Assign & Remove Students from Rooms</h1>

        <?php if (!empty($message)): ?>
            <p class="message <?php echo $message_type; ?>"><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>

        <div class="form-section">
            <h2>Assign a Student to a Room</h2>
            <form action="admin_assign_room.php" method="post" class="assign-form">
                <input type="hidden" name="assign_student" value="1">
                
                <label for="student_id">Select a Student:</label>
                <select id="student_id" name="student_id" required>
                    <option value="">-- Select Unassigned Student --</option>
                    <?php while ($student = $unassigned_students_result->fetch_assoc()): ?>
                        <option value="<?php echo htmlspecialchars($student['Student_ID']); ?>">
                            <?php echo htmlspecialchars($student['First_name'] . ' ' . $student['Last_name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>

                <label for="room_id">Select an Available Room:</label>
                <select id="room_id" name="room_id" required>
                    <option value="">-- Select Available Room --</option>
                    <?php while ($room = $available_rooms_result->fetch_assoc()): ?>
                        <option value="<?php echo htmlspecialchars($room['Room_ID']); ?>">
                            Room <?php echo htmlspecialchars($room['RoomNumber']); ?> (<?php echo htmlspecialchars($room['CurrentOccupancy']); ?>/<?php echo htmlspecialchars($room['Capacity']); ?>)
                        </option>
                    <?php endwhile; ?>
                </select>

                <button type="submit">Assign Student</button>
            </form>
        </div>

        <div class="table-section">
            <h2>Currently Assigned Students</h2>
            <?php if ($assigned_students_result->num_rows > 0): ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Student Name</th>
                            <th>Room Number</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($student = $assigned_students_result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($student['First_name'] . ' ' . $student['Last_name']); ?></td>
                                <td><?php echo htmlspecialchars($student['RoomNumber']); ?></td>
                                <td>
                                    <a href="admin_assign_room.php?remove_student_id=<?php echo htmlspecialchars($student['Student_ID']); ?>" 
                                       class="action-btn"
                                       onclick="return confirm('Are you sure you want to remove this student?');">
                                       Remove from Room
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="text-align: center;">No students are currently assigned to a room.</p>
            <?php endif; ?>
        </div>

    </div>
</body>
</html>
