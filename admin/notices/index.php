<?php
include "../../includes/auth_check.php";
include "../../config/db.php";
include "../../includes/functions.php";

$notices = mysqli_query($conn, "SELECT * FROM notices ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Notice Management</title>
    <link rel="stylesheet" href="../../public/assets/css/style.css">
</head>
<body>

<div class="admin-wrapper">
<?php include "../sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>Notice Management</h2>
        <p>Manage academy notices and announcements</p>
    </div>
    <a href="add.php" class="btn-orange">+ Add Notice</a>
</div>

<div class="section-card">
<table class="admin-table">
<thead>
<tr>
    <th>Title</th>
    <th>Date</th>
    <th>Important</th>
    <th>Status</th>
    <th>Action</th>
</tr>
</thead>

<tbody>
<?php if(mysqli_num_rows($notices) > 0){ ?>
    <?php while($row = mysqli_fetch_assoc($notices)){ ?>
        <tr>
            <td><?php echo $row['title']; ?></td>
            <td><?php echo date("d M Y", strtotime($row['notice_date'])); ?></td>
            <td><?php echo $row['is_important'] ? "⭐ Important" : "Normal"; ?></td>
            <td><?php echo showStatusBadge($row['status']); ?></td>
            <td>
                <a class="btn-small orange" href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
                <a class="btn-small red" onclick="return confirm('Delete notice?')" href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
            </td>
        </tr>
    <?php } ?>
<?php } else { ?>
    <tr>
        <td colspan="5" class="empty-text">No notices found</td>
    </tr>
<?php } ?>
</tbody>
</table>
</div>

</main>
</div>

</body>
</html>