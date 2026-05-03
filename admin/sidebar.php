<?php
$current_path = $_SERVER['REQUEST_URI'];

function isActive($keyword) {
    global $current_path;
    return strpos($current_path, $keyword) !== false ? 'active' : '';
}
?>

<aside class="sidebar">
    <div class="sidebar-logo">
        <img src="../../public/assets/images/logo/logo.png">
        <h3>DreamLift</h3>
        <p>Admin Panel</p>
    </div>

    <nav class="sidebar-menu">
        <a class="<?php echo isActive('/dashboard/'); ?>" href="../dashboard/index.php">Dashboard</a>
        <a class="<?php echo isActive('/students/'); ?>" href="../students/index.php">Students</a>
        <a class="<?php echo isActive('/fees/'); ?>" href="../fees/index.php">Fees Management</a>
        <a class="<?php echo isActive('/courses/'); ?>" href="../courses/index.php">Courses</a>
        <a class="<?php echo isActive('/notes/'); ?>" href="../notes/index.php">Notes</a>
        <a class="<?php echo isActive('/teachers/'); ?>" href="../teachers/index.php">Teachers</a>
        <a class="<?php echo isActive('/events/'); ?>" href="../events/index.php">Events</a>
        <a class="<?php echo isActive('/notices/'); ?>" href="../notices/index.php">Notices</a>
        <a class="<?php echo isActive('/banners/'); ?>" href="../banners/index.php">Banners</a>
<a class="<?php echo isActive('/toppers/'); ?>" href="../toppers/index.php">Toppers</a>
        <a class="<?php echo isActive('/messages/'); ?>" href="../messages/index.php">Messages</a>
        <a href="../logout.php" class="logout-link">Logout</a>
    </nav>
</aside>