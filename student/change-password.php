<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit();
}

$id = $_SESSION['student_id'];
$error = "";
$success = "";

if (isset($_POST['change'])) {
    $old_password = mysqli_real_escape_string($conn, trim($_POST['old_password']));
    $new_password = mysqli_real_escape_string($conn, trim($_POST['new_password']));
    $confirm_password = mysqli_real_escape_string($conn, trim($_POST['confirm_password']));

    $student = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM students WHERE id='$id'"));

    if ($old_password != $student['password']) {
        $error = "Old password is incorrect.";
    } elseif ($new_password != $confirm_password) {
        $error = "New password and confirm password do not match.";
    } elseif (strlen($new_password) < 4) {
        $error = "Password must be at least 4 characters.";
    } else {
        mysqli_query($conn, "UPDATE students SET password='$new_password' WHERE id='$id'");
        $success = "Password changed successfully.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Change Password</title>
    <link rel="stylesheet" href="../public/assets/css/style.css">
</head>
<body>

<div class="admin-wrapper">
<?php include "sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>Change Password</h2>
        <p>Update your student login password</p>
    </div>
</div>

<div class="section-card">

<?php if ($error != "") { ?>
    <div class="alert-error"><?php echo $error; ?></div>
<?php } ?>

<?php if ($success != "") { ?>
    <div class="alert-success"><?php echo $success; ?></div>
<?php } ?>

<form method="POST" class="admin-form">

    <div class="form-group">
        <label>Old Password</label>
        <input type="password" name="old_password" required>
    </div>

    <div class="form-group">
        <label>New Password</label>
        <input type="password" name="new_password" required>
    </div>

    <div class="form-group">
        <label>Confirm New Password</label>
        <input type="password" name="confirm_password" required>
    </div>

    <button name="change" class="btn-primary">Change Password</button>

</form>

</div>

</main>
</div>

</body>
</html>