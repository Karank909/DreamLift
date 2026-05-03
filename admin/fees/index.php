<?php
include "../../includes/auth_check.php";
include "../../config/db.php";
include "../../includes/functions.php";

$students = mysqli_query($conn, "
    SELECT students.*, courses.course_name 
    FROM students 
    LEFT JOIN courses ON students.course_id = courses.id
    ORDER BY students.id ASC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Fees Management</title>
    <link rel="stylesheet" href="../../public/assets/css/style.css">
</head>
<body>

<div class="admin-wrapper">

<?php include "../sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>Fees Management</h2>
        <p>Manage installments, pending fees and receipts</p>
    </div>
    <div>
        <a href="due-fees.php" class="btn-orange">Due Fees</a>
        <a href="payment-history.php" class="btn-primary">Payment History</a>
    </div>
</div>

<div class="section-card">

    <div class="table-tools">
        <input type="text" id="searchInput" placeholder="Search student, phone, course...">

        <select id="statusFilter">
            <option value="">All Status</option>
            <option value="paid">Paid</option>
            <option value="pending">Pending</option>
        </select>
    </div>

    <table class="admin-table" id="feesTable">
        <thead>
            <tr>
                <th>Photo</th>
                <th>Student</th>
                <th>Phone</th>
                <th>Course</th>
                <th>Total Fee</th>
                <th>Paid</th>
                <th>Remaining</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
        <?php if (mysqli_num_rows($students) > 0) { ?>
            <?php while ($row = mysqli_fetch_assoc($students)) { ?>
                <tr data-status="<?php echo $row['fee_status']; ?>">
                    <td>
                        <img class="table-img" src="../../uploads/students/<?php echo $row['photo'] ? $row['photo'] : 'default-student.png'; ?>">
                    </td>
                    <td><?php echo $row['student_name']; ?></td>
                    <td><?php echo $row['phone']; ?></td>
                    <td><?php echo $row['course_name']; ?></td>
                    <td>₹<?php echo number_format($row['total_fee']); ?></td>
                    <td>₹<?php echo number_format($row['paid_fee']); ?></td>
                    <td>₹<?php echo number_format($row['remaining_fee']); ?></td>
                    <td><?php echo showFeeStatus($row['fee_status']); ?></td>
                    <td>
                        <?php if ($row['remaining_fee'] > 0) { ?>
                            <a class="btn-small blue" href="add-payment.php?id=<?php echo $row['id']; ?>">Add Payment</a>
                        <?php } else { ?>
                            <span class="fee-paid">✅ Fully Paid</span>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="9" class="empty-text">No students found</td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

</div>

</main>
</div>

<script>
const searchInput = document.getElementById("searchInput");
const statusFilter = document.getElementById("statusFilter");
const rows = document.querySelectorAll("#feesTable tbody tr");

function filterFees() {
    let searchValue = searchInput.value.toLowerCase();
    let statusValue = statusFilter.value.toLowerCase();

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        let status = row.getAttribute("data-status");

        let matchSearch = text.includes(searchValue);
        let matchStatus = statusValue === "" || status === statusValue;

        row.style.display = matchSearch && matchStatus ? "" : "none";
    });
}

searchInput.addEventListener("keyup", filterFees);
statusFilter.addEventListener("change", filterFees);
</script>

</body>
</html>