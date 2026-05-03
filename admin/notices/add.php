<?php
include "../../includes/auth_check.php";
include "../../config/db.php";
include "../../includes/functions.php";

$error = "";

if(isset($_POST['save'])){
    $title = cleanInput($_POST['title']);
    $description = cleanInput($_POST['description']);
    $notice_date = cleanInput($_POST['notice_date']);
    $is_important = isset($_POST['is_important']) ? 1 : 0;

    $query = "INSERT INTO notices (title, description, notice_date, is_important)
              VALUES ('$title', '$description', '$notice_date', '$is_important')";

    if(mysqli_query($conn, $query)){
        header("Location: index.php");
        exit();
    } else {
        $error = "Failed to add notice.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Notice</title>
    <link rel="stylesheet" href="../../public/assets/css/style.css">
</head>
<body>

<div class="admin-wrapper">
<?php include "../sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>Add Notice</h2>
        <p>Create new academy announcement</p>
    </div>
    <a href="index.php" class="btn-orange">← Back</a>
</div>

<div class="section-card">

<?php if($error != ""){ ?>
    <div class="alert-error"><?php echo $error; ?></div>
<?php } ?>

<form method="POST" class="admin-form">

<div class="form-grid">
    <div class="form-group">
        <label>Notice Title</label>
        <input type="text" name="title" required>
    </div>

    <div class="form-group">
        <label>Notice Date</label>
        <input type="date" name="notice_date" value="<?php echo date('Y-m-d'); ?>" required>
    </div>
</div>

<div class="form-group">
    <label>Description</label>
    <textarea name="description" rows="6" required></textarea>
</div>

<label class="check-row">
    <input type="checkbox" name="is_important">
    Mark as Important Notice
</label>

<br><br>
<button name="save" class="btn-primary">Save Notice</button>

</form>
</div>

</main>
</div>

</body>
</html>