<?php
session_start();

$conn = new mysqli("localhost", "root", "", "hms");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $first_name = ($_POST['first_name']);
    $last_name = ($_POST['last_name']);
    $email = ($_POST['email']);
    $password = ($_POST['password']);
    $contact_info = ($_POST['contact_info']);


    $check_email_sql = "SELECT Email FROM Student WHERE Email = '$email'";
    $result = $conn->query($check_email_sql);

    if ($result->num_rows > 0) {
        $message = "Error: This email is already registered. Please use a different one or log in.";
    } else {
        $insert_sql = "INSERT INTO Student (First_name, Last_name, Email, Password, Phone ) VALUES ('$first_name', '$last_name', '$email', '$password', '$phone')";

        if ($conn->query($insert_sql) === TRUE) {
            // Redirect to a success page or the login page
            header("Location: http://localhost/hms/Login/login_student.php?registration=success");
            exit();
        } else {
            $message = "Error: " . $insert_sql . "<br>" . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<head>
    <title>Student Registration</title>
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
        <h1>Student Registration</h1>
        <?php if (!empty($message)): ?>
            <p style="color: green;"><?php echo $message; ?></p>
        <?php endif; ?>

        <form action="http://localhost/hms/Public/student_registration.php" method="post" class="login-form">

            <label for="first_name">First Name:</label>
            <input type="text" id="first_name" name="first_name" required>

            <label for="last_name">Last Name:</label>
            <input type="text" id="last_name" name="last_name" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <label for="phone">Contact Info:</label>
            <input type="text" id="phone" name="phone">

            <button type="submit" class="submit-btn student-btn">Register</button>
        </form>
        <p class="back-link"><a href="http://localhost/hms/Public/index.php">Back to Home</a></p>
    </div>

</body>
</html>
