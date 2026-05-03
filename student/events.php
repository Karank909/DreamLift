<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit();
}

$events = mysqli_query($conn, "
    SELECT * FROM events 
    WHERE status='active'
    ORDER BY event_date DESC, id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Events</title>
    <link rel="stylesheet" href="../public/assets/css/style.css">
</head>
<body>

<div class="admin-wrapper">
<?php include "sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>Events</h2>
        <p>Academy events and activities</p>
    </div>
</div>

<div class="student-event-grid">

<?php if (mysqli_num_rows($events) > 0) { ?>
    <?php while ($event = mysqli_fetch_assoc($events)) { ?>

        <div class="student-event-card">
            <div class="student-event-img">
                <img src="../uploads/events/<?php echo !empty($event['cover_image']) ? htmlspecialchars($event['cover_image']) : 'default-event.jpg'; ?>">
            </div>

            <div class="student-event-body">
                <span>
                    <?php echo !empty($event['event_date']) ? date("d M Y", strtotime($event['event_date'])) : "Academy Event"; ?>
                </span>

                <h3><?php echo htmlspecialchars($event['title']); ?></h3>

                <p><?php echo htmlspecialchars($event['description']); ?></p>
            </div>
        </div>

    <?php } ?>
<?php } else { ?>
    <div class="section-card">No events available.</div>
<?php } ?>

</div>

</main>
</div>

</body>
</html>