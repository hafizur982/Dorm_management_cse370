<?php
session_start();
include 'includes/db.php';

if(isset($_POST['student_login'])){
    $student_id = $_POST['student_id'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM students WHERE student_id='$student_id' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $_SESSION['student_id'] = $student_id;
        header("Location: student_dashboard.php");
    } else {
        echo "<script>alert('Invalid login credentials.'); window.location.href='index.php';</script>";
    }
}

if(isset($_POST['admin_login'])){
    $admin_id = $_POST['admin_id'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admin WHERE admin_id='$admin_id' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $_SESSION['admin_id'] = $admin_id;
        header("Location: admin_dashboard.php");
    } else {
        echo "<script>alert('Invalid login credentials.'); window.location.href='index.php';</script>";
    }
}
?>