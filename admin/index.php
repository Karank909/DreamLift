<?php
session_start();
include "../config/db.php";
include "../includes/functions.php";

$error = "";

if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard/index.php");
    exit();
}

if (isset($_POST['login'])) {
    $email = cleanInput($_POST['email']);
    $password = cleanInput($_POST['password']);

    $query = "SELECT * FROM admin WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $admin = mysqli_fetch_assoc($result);

        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];

        header("Location: dashboard/index.php");
        exit();
    } else {
        $error = "Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login - DreamLift Academy</title>
    <link rel="stylesheet" href="../public/assets/css/style.css">
</head>
<body class="login-body">

<div class="login-container">
    <div class="login-card">
        <img src="../public/assets/images/logo/logo.png" class="login-logo">

        <h2>DreamLift Academy</h2>
        <p>Admin Login Panel</p>

        <?php if ($error != "") { ?>
            <div class="alert-error"><?php echo $error; ?></div>
        <?php } ?>

        <form method="POST">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter admin email" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter password" required>
            </div>

            <button type="submit" name="login" class="btn-primary full-btn">Login</button>
        </form>

        <a href="../index.php" class="back-link">← Back to Website</a>
    </div>
</div>

</body>
</html>