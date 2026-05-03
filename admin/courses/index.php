<?php
include "../../includes/auth_check.php";
include "../../config/db.php";
include "../../includes/functions.php";

$courses = mysqli_query($conn, "SELECT * FROM courses ORDER BY id ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Courses</title>
    <link rel="stylesheet" href="../../public/assets/css/style.css">
</head>
<body>

<div class="admin-wrapper">

<?php include "../sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>Course Management</h2>
        <p>Manage all courses</p>
    </div>
    <a href="add.php" class="btn-orange">+ Add Course</a>
</div>

<!-- ✅ ONLY ONE section-card -->
<div class="section-card">

    <!-- 🔍 SEARCH + FILTER -->
    <div class="table-tools">
        <input type="text" id="searchInput" placeholder="Search courses...">

        <select id="statusFilter">
            <option value="">All Status</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </select>
    </div>

    <table class="admin-table">
        <thead>
        <tr>
            <th>Image</th>
            <th>Name</th>
            <th>Duration</th>
            <th>Fees</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        </thead>

        <tbody>

        <?php if(mysqli_num_rows($courses)>0){ ?>
        <?php while($row = mysqli_fetch_assoc($courses)){ ?>

        <!-- ✅ ADD data-status -->
        <tr data-status="<?php echo $row['status']; ?>">

        <td>
        <img class="table-img" src="../../uploads/courses/<?php echo $row['image'] ? $row['image'] : 'default-course.jpg'; ?>">
        </td>

        <td><?php echo $row['course_name']; ?></td>
        <td><?php echo $row['duration']; ?></td>
        <td>₹<?php echo number_format($row['fees']); ?></td>
        <td><?php echo showStatusBadge($row['status']); ?></td>

        <td>
        <a class="btn-small orange" href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
        <a class="btn-small red" onclick="return confirm('Delete course?')" href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
        </td>

        </tr>

        <?php } ?>
        <?php } else { ?>

        <tr>
        <td colspan="6" class="empty-text">No courses found</td>
        </tr>

        <?php } ?>

        </tbody>
    </table>

</div>

</main>
</div>

<!-- ✅ ADD SCRIPT HERE -->
<script>
const searchInput = document.getElementById("searchInput");
const statusFilter = document.getElementById("statusFilter");
const rows = document.querySelectorAll("tbody tr");

function filterTable() {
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

searchInput.addEventListener("keyup", filterTable);
statusFilter.addEventListener("change", filterTable);
</script>

</body>
</html>