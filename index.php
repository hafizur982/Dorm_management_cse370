<!DOCTYPE html>
<html>
<head>
    <title>Dorm Management System</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Dorm Management System</h1>
        <div class="login-options">
            <div class="login-box">
                <h2>Student Login</h2>
                <form action="login.php" method="post">
                    <input type="text" name="student_id" placeholder="Student ID" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <button type="submit" name="student_login">Login</button>
                </form>
                <p>Don't have an account? <a href="register.php">Create one</a></p>
            </div>
            <div class="login-box">
                <h2>Admin Login</h2>
                <form action="login.php" method="post">
                    <input type="text" name="admin_id" placeholder="Admin ID" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <button type="submit" name="admin_login">Login</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>