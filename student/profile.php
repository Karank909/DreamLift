<?php
session_start();
include "../config/db.php";
include "../includes/functions.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit();
}

$id = $_SESSION['student_id'];

$student = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT students.*, courses.course_name 
    FROM students 
    LEFT JOIN courses ON students.course_id = courses.id 
    WHERE students.id='$id'
"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <link rel="stylesheet" href="../public/assets/css/style.css">
</head>
<body>

<div class="admin-wrapper">
<?php include "sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>My Profile</h2>
        <p>View your personal and course details</p>
    </div>
</div>

<div class="profile-card">
    <div class="profile-left">
        <img src="../uploads/students/<?php echo $student['photo'] ? $student['photo'] : 'default-student.png'; ?>">
        <h3><?php echo $student['student_name']; ?></h3>
        <p><?php echo $student['course_name']; ?></p>
        <?php echo showFeeStatus($student['fee_status']); ?>
    </div>

    <div class="profile-right">
        <div class="profile-grid">
            <div><strong>Phone:</strong> <?php echo $student['phone']; ?></div>
            <div><strong>Parent Phone:</strong> <?php echo $student['parent_phone']; ?></div>
            <div><strong>Email:</strong> <?php echo $student['email']; ?></div>
            <div><strong>Course:</strong> <?php echo $student['course_name']; ?></div>
            <div><strong>Batch:</strong> <?php echo $student['batch_name']; ?></div>
            <div><strong>Admission Date:</strong> <?php echo $student['admission_date']; ?></div>
            <div><strong>Address:</strong> <?php echo $student['address']; ?></div>
        </div>
    </div>
</div>

</main>
</div>

</body>
</html>