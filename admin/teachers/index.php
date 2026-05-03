<?php
include "../../includes/auth_check.php";
include "../../config/db.php";
include "../../includes/functions.php";

$teachers = mysqli_query($conn, "SELECT * FROM teachers ORDER BY id ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Teacher Management</title>
    <link rel="stylesheet" href="../../public/assets/css/style.css">
</head>
<body>

<div class="admin-wrapper">

<?php include "../sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>Teacher Management</h2>
        <p>Manage teachers for public website</p>
    </div>
    <a href="add.php" class="btn-orange">+ Add Teacher</a>
</div>

<div class="section-card">

    <div class="table-tools">
        <input type="text" id="searchInput" placeholder="Search teacher, subject, qualification...">

        <select id="statusFilter">
            <option value="">All Status</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </select>
    </div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>Photo</th>
                <th>Name</th>
                <th>Subject</th>
                <th>Qualification</th>
                <th>Experience</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
        <?php if (mysqli_num_rows($teachers) > 0) { ?>
            <?php while ($row = mysqli_fetch_assoc($teachers)) { ?>
                <tr data-status="<?php echo $row['status']; ?>">
                    <td>
                        <img class="table-img" src="../../uploads/teachers/<?php echo $row['photo'] ? $row['photo'] : 'default-teacher.jpg'; ?>">
                    </td>
                    <td><?php echo $row['teacher_name']; ?></td>
                    <td><?php echo $row['subject']; ?></td>
                    <td><?php echo $row['qualification']; ?></td>
                    <td><?php echo $row['experience']; ?></td>
                    <td><?php echo showStatusBadge($row['status']); ?></td>
                    <td>
                        <a class="btn-small orange" href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
                        <a class="btn-small red" onclick="return confirm('Delete teacher?')" href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="7" class="empty-text">No teachers found</td>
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