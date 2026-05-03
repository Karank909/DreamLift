<?php
session_start();
include "../config/db.php";
include "../includes/functions.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit();
}

$id = $_SESSION['student_id'];

$student = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM students WHERE id='$id'"));

$payments = mysqli_query($conn, "
    SELECT * FROM fee_payments 
    WHERE student_id='$id'
    ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Fees</title>
    <link rel="stylesheet" href="../public/assets/css/style.css">
</head>
<body>

<div class="admin-wrapper">
<?php include "sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>My Fee Status</h2>
        <p>View fee status and payment history</p>
    </div>
</div>

<div class="dashboard-cards">
    <div class="dash-card blue-card">
        <h4>Total Fee</h4>
        <h2>₹<?php echo number_format($student['total_fee']); ?></h2>
    </div>

    <div class="dash-card green-card">
        <h4>Paid Fee</h4>
        <h2>₹<?php echo number_format($student['paid_fee']); ?></h2>
    </div>

    <div class="dash-card red-card">
        <h4>Remaining Fee</h4>
        <h2>₹<?php echo number_format($student['remaining_fee']); ?></h2>
    </div>

    <div class="dash-card orange-card">
        <h4>Status</h4>
        <h2 style="font-size:26px;">
            <?php echo $student['fee_status'] == 'paid' ? '✅ Paid' : 'Pending'; ?>
        </h2>
    </div>
</div>

<div class="section-card">
    <h3>Payment History</h3>
    <br>

    <table class="admin-table">
        <thead>
            <tr>
                <th>Receipt No</th>
                <th>Amount</th>
                <th>Mode</th>
                <th>Date</th>
                <th>Description</th>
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
                    <td><?php echo $row['description']; ?></td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="5" class="empty-text">No payment history found</td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <p style="margin-top:15px;color:#666;font-weight:700;">
        Note: Receipt will be provided by academy admin.
    </p>
</div>

</main>
</div>

</body>
</html>