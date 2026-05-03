<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit();
}

$notices = mysqli_query($conn, "
    SELECT * FROM notices 
    WHERE status='active'
    ORDER BY is_important DESC, notice_date DESC, id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Notices</title>
    <link rel="stylesheet" href="../public/assets/css/style.css">
</head>
<body>

<div class="admin-wrapper">
<?php include "sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>Notices</h2>
        <p>Latest academy notices</p>
    </div>
</div>

<div class="notice-list">
    <?php if (mysqli_num_rows($notices) > 0) { ?>
        <?php while ($notice = mysqli_fetch_assoc($notices)) { ?>
            <div class="notice-item <?php echo $notice['is_important'] ? 'important-notice' : ''; ?>">
                <?php if ($notice['is_important']) { ?>
                    <span class="important-badge">Important</span>
                <?php } ?>

                <h3><?php echo $notice['title']; ?></h3>
                <p><?php echo $notice['description']; ?></p>
                <span><?php echo date("d M Y", strtotime($notice['notice_date'])); ?></span>
            </div>
        <?php } ?>
    <?php } else { ?>
        <div class="section-card">No notices available.</div>
    <?php } ?>
</div>

</main>
</div>

</body>
</html>