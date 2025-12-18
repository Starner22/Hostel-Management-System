<?php
session_start(); // Start the session to store user information

$conn = new mysqli("localhost", "root", "", "hms");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = ($_POST['email']);
    $password = ($_POST['password']);

    $sql = "SELECT Staff_ID, Name FROM Staff WHERE Email = '$email' AND Password = '$password' AND Role = 'Admin'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();
        $_SESSION['user_id'] = $admin['Staff_ID'];
        $_SESSION['user_name'] = $admin['Name'];
        $_SESSION['user_role'] = 'admin'; 

        header("Location: http://localhost/hms/Admin/admin_dashboard.php");
        exit(); 
    } else {
        $error_message = "Invalid credentials or you do not have admin privileges.";
    }
}
?>


<!DOCTYPE html>
<head>
    <title>Admin Login</title>
    <!-- Links to the shared CSS file -->
    <link rel="stylesheet" href="http://localhost/hms/Styles/login.css">
</head>
<body>
    <header class="navbar">
        <div class="container">
            <a href="index.php" id="project-title">
                Hostel Management System
            </a>
            <div class="nav-links">
                <a href="http://localhost/hms/Login/login_intermediate.php">Login</a>
                <a href="http://localhost/hms/Public/student_registration.php" class="btn-register">Register</a>
            </div>
        </div>
    </header>

    <div class="login-container">
        <h1>Admin Login</h1>
        <!-- Display error message if login failed -->
        <?php if (!empty($error_message)): ?>
            <p style="color: red;"><?php echo $error_message; ?></p>
        <?php endif; ?>

        <form action="http://localhost/hms/Login/login_admin.php" method="post" class="login-form">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit" class="submit-btn admin-btn">Login as Admin</button>
        </form>
        <p class="back-link"><a href="http://localhost/hms/Login/login_intermediate.php">Back to User Select</a></p>
    </div>

</body>
</html>
