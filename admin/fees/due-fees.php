<?php
include "../../includes/auth_check.php";
include "../../config/db.php";
include "../../includes/functions.php";

$students = mysqli_query($conn, "
    SELECT students.*, courses.course_name 
    FROM students 
    LEFT JOIN courses ON students.course_id = courses.id
    WHERE students.remaining_fee > 0
    ORDER BY students.remaining_fee DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Due Fees</title>
    <link rel="stylesheet" href="../../public/assets/css/style.css">
</head>
<body>

<div class="admin-wrapper">

<?php include "../sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>Due Fees Students</h2>
        <p>Students with remaining balance</p>
    </div>
    <a href="index.php" class="btn-orange">← Back</a>
</div>

<div class="section-card">

    <div class="table-tools">
        <input type="text" id="searchInput" placeholder="Search due student, phone, course...">

        <select id="dueFilter">
            <option value="">All Due Amount</option>
            <option value="low">Below ₹5,000</option>
            <option value="medium">₹5,000 - ₹10,000</option>
            <option value="high">Above ₹10,000</option>
        </select>
    </div>

    <table class="admin-table" id="dueTable">
        <thead>
            <tr>
                <th>Photo</th>
                <th>Student</th>
                <th>Phone</th>
                <th>Course</th>
                <th>Total Fee</th>
                <th>Paid</th>
                <th>Due</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
        <?php if (mysqli_num_rows($students) > 0) { ?>
            <?php while ($row = mysqli_fetch_assoc($students)) { ?>
                <tr data-due="<?php echo $row['remaining_fee']; ?>">
                    <td>
                        <img class="table-img" src="../../uploads/students/<?php echo $row['photo'] ? $row['photo'] : 'default-student.png'; ?>">
                    </td>
                    <td><?php echo $row['student_name']; ?></td>
                    <td><?php echo $row['phone']; ?></td>
                    <td><?php echo $row['course_name']; ?></td>
                    <td>₹<?php echo number_format($row['total_fee']); ?></td>
                    <td>₹<?php echo number_format($row['paid_fee']); ?></td>
                    <td><strong class="red-text">₹<?php echo number_format($row['remaining_fee']); ?></strong></td>
                    <td>
                        <a class="btn-small blue" href="add-payment.php?id=<?php echo $row['id']; ?>">Add Payment</a>
                    </td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="8" class="empty-text">No due fees found. All clear ✅</td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

</div>

</main>
</div>

<script>
const searchInput = document.getElementById("searchInput");
const dueFilter = document.getElementById("dueFilter");
const rows = document.querySelectorAll("#dueTable tbody tr");

function filterDueFees() {
    let searchValue = searchInput.value.toLowerCase();
    let dueValue = dueFilter.value;

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        let dueAmount = parseFloat(row.getAttribute("data-due")) || 0;

        let matchSearch = text.includes(searchValue);
        let matchDue = true;

        if (dueValue === "low") {
            matchDue = dueAmount < 5000;
        } else if (dueValue === "medium") {
            matchDue = dueAmount >= 5000 && dueAmount <= 10000;
        } else if (dueValue === "high") {
            matchDue = dueAmount > 10000;
        }

        row.style.display = matchSearch && matchDue ? "" : "none";
    });
}

searchInput.addEventListener("keyup", filterDueFees);
dueFilter.addEventListener("change", filterDueFees);
</script>

</body>
</html>