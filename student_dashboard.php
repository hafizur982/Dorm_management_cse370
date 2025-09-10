<?php
session_start();
if(!isset($_SESSION['student_id'])){
    header("Location: index.php");
}

include 'includes/db.php';

$student_id = $_SESSION['student_id'];

$sql = "SELECT * FROM students WHERE student_id = '$student_id'";
$result = $conn->query($sql);
$student = $result->fetch_assoc();

$room_no = $student['room_no'];
$room_details = null;
if($room_no){
    $sql = "SELECT * FROM rooms WHERE room_no = '$room_no'";
    $result = $conn->query($sql);
    $room_details = $result->fetch_assoc();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>
    <div class="container">
        <h2>Welcome, <?php echo $student['name']; ?></h2>
        <a href="logout.php">Logout</a>

        <h3>Room Details</h3>
        <?php if($room_details): ?>
            <p>Room No: <?php echo $room_details['room_no']; ?></p>
            <p>Floor: <?php echo $room_details['floor']; ?></p>
            <p>Occupancy: <?php echo $room_details['occupancy']; ?></p>
        <?php else: ?>
            <p>No room assigned yet.</p>
        <?php endif; ?>

        <h3>File a Complaint</h3>
        <form action="student_dashboard.php" method="post">
            <textarea name="complaint_details" placeholder="Enter complaint details" required></textarea>
            <button type="submit" name="file_complaint">File Complaint</button>
        </form>

        <h3>Apply for Leave</h3>
        <form action="student_dashboard.php" method="post">
            <label>Start Date:</label>
            <input type="date" name="start_date" required>
            <label>End Date:</label>
            <input type="date" name="end_date" required>
            <textarea name="leave_reason" placeholder="Reason for leave" required></textarea>
            <button type="submit" name="apply_leave">Apply Leave</button>
        </form>

    </div>
</body>
</html>

<?php
if(isset($_POST['file_complaint'])){
    $complaint_details = $_POST['complaint_details'];
    $issue_date = date('Y-m-d');

    $sql = "INSERT INTO complaint (issue_date, details, student_id) VALUES ('$issue_date', '$complaint_details', '$student_id')";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Complaint filed successfully.');</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

if(isset($_POST['apply_leave'])){
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $leave_reason = $_POST['leave_reason'];

    $sql = "INSERT INTO leave_application (start_date, end_date, reason, student_id) VALUES ('$start_date', '$end_date', '$leave_reason', '$student_id')";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Leave application submitted successfully.');</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>