<!DOCTYPE html>
<head>
    <title>Login - Select User Type</title>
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
        <h1>Are you a?</h1>
        <div class="user-select">
            <a href="http://localhost/hms/Login/login_student.php" class="user-btn student-btn">Student</a>
            <a href="http://localhost/hms/Login/login_admin.php" class="user-btn admin-btn">Admin</a>
        </div>
        <p class="back-link"><a href="http://localhost/hms/Public/index.php">Back to Home</a></p>
    </div>

</body>
</html>
