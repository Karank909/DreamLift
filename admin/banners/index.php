<?php
include "../../includes/auth_check.php";
include "../../config/db.php";

$banners = mysqli_query($conn, "SELECT * FROM home_banners ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Banners</title>
    <link rel="stylesheet" href="../../public/assets/css/style.css">
</head>
<body>

<div class="admin-wrapper">
<?php include "../sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>Home Banners</h2>
        <p>Manage homepage slider banners</p>
    </div>
    <a href="add.php" class="btn-orange">+ Add Banner</a>
</div>

<div class="section-card">

<table class="admin-table">
<thead>
<tr>
    <th>Image</th>
    <th>Title</th>
    <th>Button</th>
    <th>Status</th>
    <th>Action</th>
</tr>
</thead>

<tbody>

<?php if(mysqli_num_rows($banners)>0){ ?>
<?php while($row=mysqli_fetch_assoc($banners)){ ?>

<tr>
<td>
<img class="table-img" src="../../uploads/banners/<?php echo $row['image'] ? $row['image'] : 'default-banner.jpg'; ?>">
</td>

<td><?php echo $row['title']; ?></td>

<td>
<?php echo $row['button_text']; ?>
</td>

<td>
<?php echo $row['status']; ?>
</td>

<td>
<a class="btn-small orange" href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
<a class="btn-small red" onclick="return confirm('Delete banner?')" href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
</td>
</tr>

<?php } ?>
<?php } else { ?>

<tr>
<td colspan="5" class="empty-text">No banners found</td>
</tr>

<?php } ?>

</tbody>
</table>

</div>

</main>
</div>

</body>
</html>