<?php
include "../../includes/auth_check.php";
include "../../config/db.php";

$payments = mysqli_query($conn, "
    SELECT fp.*, s.student_name, s.phone, s.photo, c.course_name
    FROM fee_payments fp
    JOIN students s ON fp.student_id = s.id
    LEFT JOIN courses c ON s.course_id = c.id
    ORDER BY fp.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment History</title>
    <link rel="stylesheet" href="../../public/assets/css/style.css">
</head>
<body>

<div class="admin-wrapper">

<?php include "../sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>Payment History</h2>
        <p>All student fee payment records</p>
    </div>
    <a href="index.php" class="btn-orange">← Back</a>
</div>

<div class="section-card">

    <div class="table-tools">
        <input type="text" id="searchInput" placeholder="Search student, phone, course, receipt no...">

        <select id="modeFilter">
            <option value="">All Payment Modes</option>
            <option value="cash">Cash</option>
            <option value="upi">UPI</option>
            <option value="card">Card</option>
            <option value="bank transfer">Bank Transfer</option>
        </select>
    </div>

    <table class="admin-table" id="paymentTable">
        <thead>
            <tr>
                <th>Student</th>
                <th>Phone</th>
                <th>Course</th>
                <th>Receipt No</th>
                <th>Amount</th>
                <th>Mode</th>
                <th>Date</th>
                <th>Receipt</th>
            </tr>
        </thead>

        <tbody>
        <?php if (mysqli_num_rows($payments) > 0) { ?>
            <?php while ($row = mysqli_fetch_assoc($payments)) { ?>
                <tr data-mode="<?php echo strtolower($row['payment_mode']); ?>">
                    <td>
                        <div class="student-mini">
                            <img src="../../uploads/students/<?php echo $row['photo'] ? $row['photo'] : 'default-student.png'; ?>">
                            <span><?php echo $row['student_name']; ?></span>
                        </div>
                    </td>
                    <td><?php echo $row['phone']; ?></td>
                    <td><?php echo $row['course_name']; ?></td>
                    <td><?php echo $row['receipt_no']; ?></td>
                    <td>₹<?php echo number_format($row['payment_amount']); ?></td>
                    <td><?php echo $row['payment_mode']; ?></td>
                    <td><?php echo date("d M Y", strtotime($row['payment_date'])); ?></td>
                    <td>
                        <a class="btn-small blue" href="../receipts/view.php?id=<?php echo $row['id']; ?>">View</a>
                    </td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="8" class="empty-text">No payment history found</td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

</div>

</main>
</div>

<script>
const searchInput = document.getElementById("searchInput");
const modeFilter = document.getElementById("modeFilter");
const rows = document.querySelectorAll("#paymentTable tbody tr");

function filterPayments() {
    let searchValue = searchInput.value.toLowerCase();
    let modeValue = modeFilter.value.toLowerCase();

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        let mode = row.getAttribute("data-mode");

        let matchSearch = text.includes(searchValue);
        let matchMode = modeValue === "" || mode === modeValue;

        row.style.display = matchSearch && matchMode ? "" : "none";
    });
}

searchInput.addEventListener("keyup", filterPayments);
modeFilter.addEventListener("change", filterPayments);
</script>

</body>
</html>