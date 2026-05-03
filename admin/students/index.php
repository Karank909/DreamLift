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
    <title>Students - DreamLift Academy</title>
    <link rel="stylesheet" href="../../public/assets/css/style.css">
</head>
<body>

<div class="admin-wrapper">

<?php include "../sidebar.php"; ?>

<main class="admin-main">

    <div class="topbar">
        <div>
            <h2>Student Management</h2>
            <p>Manage students, fees and profile images</p>
        </div>
        <a href="add.php" class="btn-orange">+ Add Student</a>
    </div>

    <div class="section-card">

        <div class="table-tools">
            <input type="text" id="searchInput" placeholder="Search by name, phone, course...">

            <select id="statusFilter">
                <option value="">All Status</option>
                <option value="paid">Paid</option>
                <option value="pending">Pending</option>
            </select>
        </div>

        <table class="admin-table" id="studentsTable">
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Name</th>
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
                            <a class="btn-small blue" href="view.php?id=<?php echo $row['id']; ?>">View</a>
                            <a class="btn-small orange" href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
                            <a class="btn-small red" onclick="return confirm('Delete this student?')" href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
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
const rows = document.querySelectorAll("#studentsTable tbody tr");

function filterStudents() {
    let searchValue = searchInput.value.toLowerCase();
    let statusValue = statusFilter.value.toLowerCase();

    rows.forEach(row => {
        let rowText = row.innerText.toLowerCase();
        let rowStatus = row.getAttribute("data-status");

        let matchSearch = rowText.includes(searchValue);
        let matchStatus = statusValue === "" || rowStatus === statusValue;

        row.style.display = matchSearch && matchStatus ? "" : "none";
    });
}

searchInput.addEventListener("keyup", filterStudents);
statusFilter.addEventListener("change", filterStudents);
</script>

</body>
</html>