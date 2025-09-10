<?php
session_start();
if(!isset($_SESSION['admin_id'])){
    header("Location: index.php");
}

include 'includes/db.php';

// Handle student removal
if(isset($_POST['remove_student'])){
    $student_id = $_POST['student_id'];
    $sql = "DELETE FROM students WHERE student_id = '$student_id'";
    $conn->query($sql);
}

// Handle room assignment
if(isset($_POST['assign_room'])){
    $student_id = $_POST['student_id'];
    $room_no = $_POST['room_no'];

    // Check room occupancy
    $sql = "SELECT occupancy FROM rooms WHERE room_no = '$room_no'";
    $result = $conn->query($sql);
    $room = $result->fetch_assoc();

    if($room['occupancy'] < 4){
        $sql = "UPDATE students SET room_no = '$room_no' WHERE student_id = '$student_id'";
        $conn->query($sql);

        $sql = "UPDATE rooms SET occupancy = occupancy + 1 WHERE room_no = '$room_no'";
        $conn->query($sql);
    } else {
        echo "<script>alert('Room is full.');</script>";
    }
}

// Handle complaint resolution
if(isset($_POST['resolve_complaint'])){
    $complaint_id = $_POST['complaint_id'];
    $sql = "UPDATE complaint SET status = 'resolved' WHERE complaint_id = '$complaint_id'";
    $conn->query($sql);
}

// Handle leave approval
if(isset($_POST['approve_leave'])){
    $application_id = $_POST['application_id'];
    $sql = "UPDATE leave_application SET status = 'approved' WHERE application_id = '$application_id'";
    $conn->query($sql);
}

$students = $conn->query("SELECT * FROM students");
$rooms = $conn->query("SELECT * FROM rooms");
$complaints = $conn->query("SELECT * FROM complaint JOIN students ON complaint.student_id = students.student_id");
$leave_applications = $conn->query("SELECT * FROM leave_application JOIN students ON leave_application.student_id = students.student_id");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>
    <div class="container">
        <h2>Admin Dashboard</h2>
        <a href="logout.php">Logout</a>

        <h3>Manage Students</h3>
        <table>
            <tr>
                <th>Student ID</th>
                <th>Name</th>
                <th>Room No</th>
                <th>Action</th>
            </tr>
            <?php while($student = $students->fetch_assoc()): ?>
            <tr>
                <td><?php echo $student['student_id']; ?></td>
                <td><?php echo $student['name']; ?></td>
                <td><?php echo $student['room_no']; ?></td>
                <td>
                    <form action="admin_dashboard.php" method="post" style="display:inline;">
                        <input type="hidden" name="student_id" value="<?php echo $student['student_id']; ?>">
                        <button type="submit" name="remove_student">Remove</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>

        <h3>Assign Room</h3>
        <form action="admin_dashboard.php" method="post">
            <select name="student_id" required>
                <option value="">Select Student</option>
                <?php 
                $students->data_seek(0); // Reset pointer
                while($student = $students->fetch_assoc()): 
                ?>
                <option value="<?php echo $student['student_id']; ?>"><?php echo $student['name']; ?></option>
                <?php endwhile; ?>
            </select>
            <select name="room_no" required>
                <option value="">Select Room</option>
                <?php while($room = $rooms->fetch_assoc()): ?>
                <option value="<?php echo $room['room_no']; ?>"><?php echo $room['room_no']; ?> (Occupancy: <?php echo $room['occupancy']; ?>)</option>
                <?php endwhile; ?>
            </select>
            <button type="submit" name="assign_room">Assign Room</button>
        </form>

        <h3>Complaints</h3>
        <table>
            <tr>
                <th>Complaint ID</th>
                <th>Student Name</th>
                <th>Details</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php while($complaint = $complaints->fetch_assoc()): ?>
            <tr>
                <td><?php echo $complaint['complaint_id']; ?></td>
                <td><?php echo $complaint['name']; ?></td>
                <td><?php echo $complaint['details']; ?></td>
                <td><?php echo $complaint['status']; ?></td>
                <td>
                    <?php if($complaint['status'] == 'pending'): ?>
                    <form action="admin_dashboard.php" method="post" style="display:inline;">
                        <input type="hidden" name="complaint_id" value="<?php echo $complaint['complaint_id']; ?>">
                        <button type="submit" name="resolve_complaint">Resolve</button>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>

        <h3>Leave Applications</h3>
        <table>
            <tr>
                <th>Application ID</th>
                <th>Student Name</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Reason</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php while($leave = $leave_applications->fetch_assoc()): ?>
            <tr>
                <td><?php echo $leave['application_id']; ?></td>
                <td><?php echo $leave['name']; ?></td>
                <td><?php echo $leave['start_date']; ?></td>
                <td><?php echo $leave['end_date']; ?></td>
                <td><?php echo $leave['reason']; ?></td>
                <td><?php echo $leave['status']; ?></td>
                <td>
                    <?php if($leave['status'] == 'pending'): ?>
                    <form action="admin_dashboard.php" method="post" style="display:inline;">
                        <input type="hidden" name="application_id" value="<?php echo $leave['application_id']; ?>">
                        <button type="submit" name="approve_leave">Approve</button>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>

    </div>
</body>
</html>