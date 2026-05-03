<?php
session_start();
include "../config/db.php";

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

$total_payments = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) AS total FROM fee_payments WHERE student_id='$id'
"))['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="../public/assets/css/style.css">
</head>
<body>

<div class="admin-wrapper">

<?php include "sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>Student Dashboard</h2>
        <p>Welcome, <?php echo $student['student_name']; ?></p>
    </div>
</div>

<div class="dashboard-cards">

    <div class="dash-card blue-card">
        <h4>Course</h4>
        <h2 style="font-size:24px;"><?php echo $student['course_name']; ?></h2>
        <p>Your enrolled course</p>
    </div>

    <div class="dash-card green-card">
        <h4>Paid Fee</h4>
        <h2>₹<?php echo number_format($student['paid_fee']); ?></h2>
        <p>Total paid amount</p>
    </div>

    <div class="dash-card red-card">
        <h4>Remaining Fee</h4>
        <h2>₹<?php echo number_format($student['remaining_fee']); ?></h2>
        <p>Pending balance</p>
    </div>

    <div class="dash-card orange-card">
        <h4>Payments</h4>
        <h2><?php echo $total_payments; ?></h2>
        <p>Total installments</p>
    </div>

</div>

<div class="section-card">
    <h3>Fee Status</h3>
    <br>

    <?php if ($student['fee_status'] == 'paid') { ?>
        <span class="fee-paid">✅ Fully Paid</span>
    <?php } else { ?>
        <span class="fee-pending">Pending Fee: ₹<?php echo number_format($student['remaining_fee']); ?></span>
    <?php } ?>
</div>

</main>
</div>

</body>
</html>