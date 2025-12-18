<?php
session_start();

$conn = new mysqli("localhost", "root", "", "hms");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = ($_POST['email']);
    $password = ($_POST['password']);
    $sql = "SELECT Student_ID, First_name FROM Student WHERE Email = '$email' AND Password = '$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $student = $result->fetch_assoc();
        $_SESSION['user_id'] = $student['Student_ID'];
        $_SESSION['user_name'] = $student['First_name'];
        $_SESSION['user_role'] = 'student'; 

        header("Location: http://localhost/hms/Public/student_dashboard.php");
        exit();
    } else {
        $error_message = "Invalid email or password. Please try again.";
    }
}
?>
<!DOCTYPE html>
<head>
    <title>Student Login</title>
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
        <h1>Student Login</h1>
        <!-- Display error message if login failed -->
        <?php if (!empty($error_message)): ?>
            <p style="color: red;"><?php echo $error_message; ?></p>
        <?php endif; ?>

        <form action="http://localhost/hms/Login/login_student.php" method="post" class="login-form">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit" class="submit-btn student-btn">Login as Student</button>
        </form>
        <p class="back-link"><a href="http://localhost/hms/Login/login_intermediate.php">Back to User Select</a></p>
    </div>

</body>
</html>
