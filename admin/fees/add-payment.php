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

$error = "";

if (isset($_POST['pay'])) {
    $amount = cleanInput($_POST['amount']);
    $payment_mode = cleanInput($_POST['payment_mode']);
    $payment_date = cleanInput($_POST['payment_date']);
    $description = cleanInput($_POST['description']);

    if ($amount <= 0) {
        $error = "Please enter valid amount.";
    } elseif ($amount > $student['remaining_fee']) {
        $error = "Payment amount cannot be greater than remaining fee.";
    } else {
        $receipt_no = generateReceiptNo();

        mysqli_query($conn, "
            INSERT INTO fee_payments 
            (student_id, receipt_no, payment_amount, payment_mode, payment_date, description)
            VALUES
            ('$id', '$receipt_no', '$amount', '$payment_mode', '$payment_date', '$description')
        ");

        $new_paid = $student['paid_fee'] + $amount;
        $new_remaining = $student['total_fee'] - $new_paid;

        if ($new_remaining <= 0) {
            $new_remaining = 0;
            $fee_status = "paid";
        } else {
            $fee_status = "pending";
        }

        mysqli_query($conn, "
            UPDATE students SET
            paid_fee='$new_paid',
            remaining_fee='$new_remaining',
            fee_status='$fee_status'
            WHERE id='$id'
        ");

        $payment_id = mysqli_insert_id($conn);

        header("Location: ../receipts/view.php?id=$payment_id");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Payment</title>
    <link rel="stylesheet" href="../../public/assets/css/style.css">
</head>
<body>

<div class="admin-wrapper">

<?php include "../sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>Add Installment Payment</h2>
        <p>Receive fee payment and generate receipt</p>
    </div>
    <a href="index.php" class="btn-orange">← Back</a>
</div>

<div class="profile-card">
    <div class="profile-left">
        <img src="../../uploads/students/<?php echo $student['photo'] ? $student['photo'] : 'default-student.png'; ?>">
        <h3><?php echo $student['student_name']; ?></h3>
        <p><?php echo $student['course_name']; ?></p>
        <?php echo showFeeStatus($student['fee_status']); ?>
    </div>

    <div class="profile-right">
        <div class="fee-box">
            <div><strong>Total Fee:</strong> ₹<?php echo number_format($student['total_fee']); ?></div>
            <div><strong>Paid Fee:</strong> ₹<?php echo number_format($student['paid_fee']); ?></div>
            <div><strong>Remaining Fee:</strong> ₹<?php echo number_format($student['remaining_fee']); ?></div>
        </div>
    </div>
</div>

<div class="section-card">

<?php if ($error != "") { ?>
    <div class="alert-error"><?php echo $error; ?></div>
<?php } ?>

<form method="POST" class="admin-form">

    <div class="form-grid">
        <div class="form-group">
            <label>Payment Amount</label>
            <input type="number" name="amount" max="<?php echo $student['remaining_fee']; ?>" required>
        </div>

        <div class="form-group">
            <label>Payment Mode</label>
            <select name="payment_mode" required>
                <option value="Cash">Cash</option>
                <option value="UPI">UPI</option>
                <option value="Card">Card</option>
                <option value="Bank Transfer">Bank Transfer</option>
            </select>
        </div>

        <div class="form-group">
            <label>Payment Date</label>
            <input type="date" name="payment_date" value="<?php echo date('Y-m-d'); ?>" required>
        </div>

        <div class="form-group">
            <label>Description</label>
            <input type="text" name="description" value="Course Fee Payment">
        </div>
    </div>

    <button type="submit" name="pay" class="btn-primary">Save Payment & Generate Receipt</button>

</form>

</div>

</main>
</div>

</body>
</html>