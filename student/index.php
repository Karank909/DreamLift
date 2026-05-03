<?php
session_start();
include "../config/db.php";

$error = "";

if (isset($_SESSION['student_id'])) {
    header("Location: dashboard.php");
    exit();
}

if (isset($_POST['login'])) {
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $password = mysqli_real_escape_string($conn, trim($_POST['password']));

    $query = "SELECT * FROM students WHERE phone='$phone' AND password='$password' AND status='active'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $student = mysqli_fetch_assoc($result);

        $_SESSION['student_id'] = $student['id'];
        $_SESSION['student_name'] = $student['student_name'];

        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid phone or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Login - DreamLift Academy</title>
    <link rel="stylesheet" href="../public/assets/css/style.css">
</head>
<body class="login-body">

<div class="login-container">
    <div class="login-card">
        <img src="../public/assets/images/logo/logo.png" class="login-logo">

        <h2>Student Login</h2>
        <p>DreamLift Academy</p>

        <?php if ($error != "") { ?>
            <div class="alert-error"><?php echo $error; ?></div>
        <?php } ?>

        <form method="POST">
            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <button name="login" class="btn-primary full-btn">Login</button>
        </form>

        <a href="../index.php" class="back-link">← Back to Website</a>
    </div>
</div>

</body>
</html>