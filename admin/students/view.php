<?php
include "../../includes/auth_check.php";
include "../../config/db.php";
include "../../includes/functions.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

$student = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT students.*, courses.course_name 
    FROM students 
    LEFT JOIN courses ON students.course_id = courses.id
    WHERE students.id='$id'
"));

$payments = mysqli_query($conn, "
    SELECT * FROM fee_payments 
    WHERE student_id='$id'
    ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Student</title>
    <link rel="stylesheet" href="../../public/assets/css/style.css">
</head>
<body>

<div class="admin-wrapper">

<!-- Sidebar same as before -->
<?php include "../sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>Student Profile</h2>
        <p>Complete details and payment history</p>
    </div>
    <a href="index.php" class="btn-orange">← Back</a>
</div>

<div class="profile-card">

    <div class="profile-left">
        <img src="../../uploads/students/<?php echo $student['photo'] ? $student['photo'] : 'default-student.png'; ?>">
        <h3><?php echo $student['student_name']; ?></h3>
        <p><?php echo $student['course_name']; ?></p>
        <span><?php echo showFeeStatus($student['fee_status']); ?></span>
    </div>

    <div class="profile-right">

        <div class="profile-grid">
            <div><strong>Phone:</strong> <?php echo $student['phone']; ?></div>
            <div><strong>Parent:</strong> <?php echo $student['parent_phone']; ?></div>
            <div><strong>Email:</strong> <?php echo $student['email']; ?></div>
            <div><strong>Batch:</strong> <?php echo $student['batch_name']; ?></div>
            <div><strong>Admission:</strong> <?php echo $student['admission_date']; ?></div>
        </div>

        <div class="fee-box">
            <div>Total Fee: ₹<?php echo number_format($student['total_fee']); ?></div>
            <div>Paid: ₹<?php echo number_format($student['paid_fee']); ?></div>
            <div>Remaining: ₹<?php echo number_format($student['remaining_fee']); ?></div>
        </div>

    </div>

</div>

<div class="section-card">
    <h3>Payment History</h3>

    <table class="admin-table">
        <thead>
            <tr>
                <th>Receipt</th>
                <th>Amount</th>
                <th>Mode</th>
                <th>Date</th>
            </tr>
        </thead>

        <tbody>
        <?php if (mysqli_num_rows($payments) > 0) { ?>
            <?php while ($row = mysqli_fetch_assoc($payments)) { ?>
                <tr>
                    <td><?php echo $row['receipt_no']; ?></td>
                    <td>₹<?php echo number_format($row['payment_amount']); ?></td>
                    <td><?php echo $row['payment_mode']; ?></td>
                    <td><?php echo date("d M Y", strtotime($row['payment_date'])); ?></td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="4" class="empty-text">No payments yet</td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

</main>
</div>

</body>
</html>