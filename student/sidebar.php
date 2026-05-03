<?php
$current = basename($_SERVER['PHP_SELF']);

function studentActive($page) {
    global $current;
    return $current == $page ? "active" : "";
}
?>

<aside class="sidebar">
    <div class="sidebar-logo">
        <img src="../public/assets/images/logo/logo.png">
        <h3>DreamLift</h3>
        <p>Student Panel</p>
    </div>

    <nav class="sidebar-menu">
        <a class="<?php echo studentActive('dashboard.php'); ?>" href="dashboard.php">Dashboard</a>
        <a class="<?php echo studentActive('profile.php'); ?>" href="profile.php">Profile</a>
        <a class="<?php echo studentActive('fees.php'); ?>" href="fees.php">Fee Status</a>
        <a class="<?php echo studentActive('notes.php'); ?>" href="notes.php">Notes</a>
        <a class="<?php echo studentActive('notices.php'); ?>" href="notices.php">Notices</a>
        <a class="<?php echo studentActive('events.php'); ?>" href="events.php">Events</a>
        <a class="<?php echo studentActive('change-password.php'); ?>" href="change-password.php">Change Password</a>
        <a href="logout.php" class="logout-link">Logout</a>
    </nav>
</aside>