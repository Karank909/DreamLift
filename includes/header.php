<?php include "config/db.php"; ?>
<?php $page = basename($_SERVER['PHP_SELF']); ?>

<!DOCTYPE html>
<html>
<head>
    <title>DreamLift Academy</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="public/assets/css/style.css">
    <link rel="stylesheet" href="public/assets/css/home.css?v=2">
    <link rel="stylesheet" href="public/assets/css/responsive.css">
</head>
<body>

<header class="site-header">
    <div class="site-container nav-flex">

        <a href="index.php" class="brand">
            <img src="public/assets/images/logo/logo.png" alt="DreamLift Academy">
            <span>DreamLift Academy</span>
        </a>

        <button class="menu-toggle" id="menuToggle">☰</button>

        <nav class="main-nav" id="mainNav">
            <a class="<?php echo ($page=='index.php') ? 'active' : ''; ?>" href="index.php">Home</a>
            <a class="<?php echo ($page=='about.php') ? 'active' : ''; ?>" href="about.php">About</a>
            <a class="<?php echo ($page=='courses.php' || $page=='course-detail.php') ? 'active' : ''; ?>" href="courses.php">Courses</a>
            <a class="<?php echo ($page=='teachers.php' || $page=='teacher-detail.php') ? 'active' : ''; ?>" href="teachers.php">Teachers</a>
            <a class="<?php echo ($page=='events.php' || $page=='event-detail.php') ? 'active' : ''; ?>" href="events.php">Events</a>
            <a class="<?php echo ($page=='notices.php') ? 'active' : ''; ?>" href="notices.php">Notices</a>
            <a class="<?php echo ($page=='contact.php') ? 'active' : ''; ?>" href="contact.php">Contact</a>

            <a href="student/index.php" class="student-btn">Student Login</a>
            <a href="admin/index.php" class="admin-btn">Admin Login</a>
        </nav>

    </div>
</header>