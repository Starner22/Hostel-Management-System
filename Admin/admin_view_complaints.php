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

$sql = "SELECT c.Complaint_ID, c.Student_ID, c.Description , s.First_name, s.Last_name 
        FROM Complaint c
        INNER JOIN Student s ON c.Student_ID = s.Student_ID
        ORDER BY c.Complaint_ID DESC";
$result = $conn->query($sql);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Complaints</title>
    <link rel="stylesheet" href="http://localhost/hms/Styles/admin_dashboard.css">
    <style>
        .main-content {
            padding: 20px;
            max-width: 1200px;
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

        .table-container {
            overflow-x: auto;
            margin-top: 20px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .data-table th, .data-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .data-table th {
            background-color: #007bff;
            color: white;
            text-transform: uppercase;
            font-weight: 600;
        }

        .data-table tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .data-table tr:hover {
            background-color: #e9ecef;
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
        <h1>Complaints</h1>
        <?php if ($result->num_rows > 0): ?>
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Complaint ID</th>
                            <th>Student Name</th>
                            <th>Student ID</th>
                            <th>Complaint</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo ($row['Complaint_ID']); ?></td>
                                <td><?php echo ($row['First_name'] . ' ' . $row['Last_name']); ?></td>
                                <td><?php echo ($row['Student_ID']); ?></td>
                                <td><?php echo ($row['Description']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p>No complaints found.</p>
        <?php endif; ?>
    </div>
</body>
</html>
