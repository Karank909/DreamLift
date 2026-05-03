<?php
include "../../includes/auth_check.php";
include "../../config/db.php";

$toppers = mysqli_query($conn, "SELECT * FROM toppers ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Toppers</title>
    <link rel="stylesheet" href="../../public/assets/css/style.css">
</head>
<body>

<div class="admin-wrapper">
<?php include "../sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>Topper Students</h2>
        <p>Manage topper students shown on homepage</p>
    </div>
    <a href="add.php" class="btn-orange">+ Add Topper</a>
</div>

<div class="section-card">

<table class="admin-table">
<thead>
<tr>
    <th>Photo</th>
    <th>Name</th>
    <th>Class</th>
    <th>Marks</th>
    <th>Achievement</th>
    <th>Status</th>
    <th>Action</th>
</tr>
</thead>

<tbody>

<?php if(mysqli_num_rows($toppers)>0){ ?>
<?php while($row=mysqli_fetch_assoc($toppers)){ ?>

<tr>
<td>
<img class="table-img" src="../../uploads/toppers/<?php echo $row['photo'] ? $row['photo'] : 'default-topper.jpg'; ?>">
</td>

<td><?php echo $row['student_name']; ?></td>
<td><?php echo $row['class_name']; ?></td>
<td><?php echo $row['marks']; ?></td>
<td><?php echo $row['achievement']; ?></td>
<td><?php echo $row['status']; ?></td>

<td>
<a class="btn-small orange" href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
<a class="btn-small red" onclick="return confirm('Delete topper?')" href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
</td>
</tr>

<?php } ?>
<?php } else { ?>

<tr>
<td colspan="7" class="empty-text">No toppers found</td>
</tr>

<?php } ?>

</tbody>
</table>

</div>

</main>
</div>

</body>
</html>