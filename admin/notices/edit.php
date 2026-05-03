<?php
include "../../includes/auth_check.php";
include "../../config/db.php";
include "../../includes/functions.php";

if(!isset($_GET['id'])){
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$notice = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM notices WHERE id='$id'"));

if(isset($_POST['update'])){
    $title = cleanInput($_POST['title']);
    $description = cleanInput($_POST['description']);
    $notice_date = cleanInput($_POST['notice_date']);
    $is_important = isset($_POST['is_important']) ? 1 : 0;
    $status = cleanInput($_POST['status']);

    mysqli_query($conn, "
        UPDATE notices SET
        title='$title',
        description='$description',
        notice_date='$notice_date',
        is_important='$is_important',
        status='$status'
        WHERE id='$id'
    ");

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Notice</title>
    <link rel="stylesheet" href="../../public/assets/css/style.css">
</head>
<body>

<div class="admin-wrapper">
<?php include "../sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>Edit Notice</h2>
        <p>Update notice information</p>
    </div>
    <a href="index.php" class="btn-orange">← Back</a>
</div>

<div class="section-card">

<form method="POST" class="admin-form">

<div class="form-grid">
    <div class="form-group">
        <label>Notice Title</label>
        <input type="text" name="title" value="<?php echo $notice['title']; ?>" required>
    </div>

    <div class="form-group">
        <label>Notice Date</label>
        <input type="date" name="notice_date" value="<?php echo $notice['notice_date']; ?>" required>
    </div>

    <div class="form-group">
        <label>Status</label>
        <select name="status">
            <option value="active" <?php if($notice['status']=='active') echo "selected"; ?>>Active</option>
            <option value="inactive" <?php if($notice['status']=='inactive') echo "selected"; ?>>Inactive</option>
        </select>
    </div>
</div>

<div class="form-group">
    <label>Description</label>
    <textarea name="description" rows="6" required><?php echo $notice['description']; ?></textarea>
</div>

<label class="check-row">
    <input type="checkbox" name="is_important" <?php if($notice['is_important']) echo "checked"; ?>>
    Mark as Important Notice
</label>

<br><br>
<button name="update" class="btn-primary">Update Notice</button>

</form>
</div>

</main>
</div>

</body>
</html>