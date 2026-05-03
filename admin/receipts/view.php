<?php
include "../../includes/auth_check.php";
include "../../config/db.php";
include "../../includes/functions.php";

if (!isset($_GET['id'])) {
    header("Location: ../fees/payment-history.php");
    exit();
}

$id = $_GET['id'];

$receipt = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT fp.*, 
           s.student_name, s.phone, s.parent_phone, s.batch_name, 
           s.total_fee, s.paid_fee, s.remaining_fee, s.fee_status, s.photo,
           c.course_name
    FROM fee_payments fp
    JOIN students s ON fp.student_id = s.id
    LEFT JOIN courses c ON s.course_id = c.id
    WHERE fp.id='$id'
"));

if (!$receipt) {
    header("Location: ../fees/payment-history.php");
    exit();
}

$payment_status = ($receipt['remaining_fee'] <= 0) ? "Fully Paid" : "Partial Payment";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Fee Receipt - <?php echo $receipt['receipt_no']; ?></title>
    <link rel="stylesheet" href="../../public/assets/css/style.css">
</head>
<body class="receipt-body">

<div class="receipt-actions">
    <a href="../fees/payment-history.php" class="btn-orange">← Back</a>
    <button onclick="window.print()" class="btn-primary">Print Receipt</button>
</div>

<div class="premium-receipt">

    <div class="receipt-brand">
        <div class="brand-left">
            <img src="../../public/assets/images/logo/logo.png">
            <div>
                <h1>DreamLift Academy</h1>
                <p>Bhilai, Chhattisgarh</p>
                <p>Phone: +91 9876543210 | Email: dreamliftacademy@gmail.com</p>
            </div>
        </div>

        <div class="receipt-label">
            <span>FEE RECEIPT</span>
            <strong><?php echo $receipt['receipt_no']; ?></strong>
        </div>
    </div>

    <div class="receipt-meta">
        <div>
            <span>Payment Date</span>
            <strong><?php echo date("d M Y", strtotime($receipt['payment_date'])); ?></strong>
        </div>

        <div>
            <span>Payment Mode</span>
            <strong><?php echo $receipt['payment_mode']; ?></strong>
        </div>

        <div>
            <span>Status</span>
            <strong class="<?php echo $receipt['remaining_fee'] <= 0 ? 'paid-text' : 'pending-text'; ?>">
                <?php echo $payment_status; ?>
            </strong>
        </div>
    </div>

    <div class="receipt-student-section">
        <div class="receipt-student-photo">
            <img src="../../uploads/students/<?php echo $receipt['photo'] ? $receipt['photo'] : 'default-student.png'; ?>">
        </div>

        <div class="receipt-student-details">
            <h2><?php echo $receipt['student_name']; ?></h2>

            <div class="receipt-detail-grid">
                <div>
                    <span>Phone</span>
                    <strong><?php echo $receipt['phone']; ?></strong>
                </div>

                <div>
                    <span>Parent Phone</span>
                    <strong><?php echo $receipt['parent_phone']; ?></strong>
                </div>

                <div>
                    <span>Course</span>
                    <strong><?php echo $receipt['course_name']; ?></strong>
                </div>

                <div>
                    <span>Batch</span>
                    <strong><?php echo $receipt['batch_name']; ?></strong>
                </div>
            </div>
        </div>
    </div>

    <table class="premium-receipt-table">
        <thead>
            <tr>
                <th>Description</th>
                <th>Payment Mode</th>
                <th>Date</th>
                <th class="right-text">Amount</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td><?php echo $receipt['description']; ?></td>
                <td><?php echo $receipt['payment_mode']; ?></td>
                <td><?php echo date("d M Y", strtotime($receipt['payment_date'])); ?></td>
                <td class="right-text">₹<?php echo number_format($receipt['payment_amount']); ?></td>
            </tr>
        </tbody>
    </table>

    <div class="receipt-summary-area">
        <div class="receipt-note">
            <h4>Note</h4>
            <p>This is a computer generated receipt. Please keep it for future reference.</p>
        </div>

        <div class="receipt-total-box">
            <div>
                <span>Total Course Fee</span>
                <strong>₹<?php echo number_format($receipt['total_fee']); ?></strong>
            </div>

            <div>
                <span>Total Paid Till Now</span>
                <strong>₹<?php echo number_format($receipt['paid_fee']); ?></strong>
            </div>

            <div>
                <span>Remaining Fee</span>
                <strong>₹<?php echo number_format($receipt['remaining_fee']); ?></strong>
            </div>

            <div class="grand-total">
                <span>Current Paid Amount</span>
                <strong>₹<?php echo number_format($receipt['payment_amount']); ?></strong>
            </div>
        </div>
    </div>

    <div class="receipt-bottom">
        <div>
            <p><strong>Generated By:</strong> DreamLift Academy Admin</p>
            <p><strong>Receipt No:</strong> <?php echo $receipt['receipt_no']; ?></p>
        </div>

        <div class="premium-signature">
            <div></div>
            <p>Authorized Signature</p>
        </div>
    </div>

</div>

</body>
</html>