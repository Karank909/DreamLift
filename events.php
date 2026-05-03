<?php include "includes/header.php"; ?>

<?php
$events = mysqli_query($conn, "
    SELECT * FROM events 
    WHERE status='active' 
    ORDER BY event_date DESC, id DESC
");
?>

<section class="page-banner">
    <div class="site-container">
        <h1>Academy Events</h1>
        <p>Explore our latest events, activities and student moments.</p>
    </div>
</section>

<section class="public-section">
    <div class="site-container">

        <div class="premium-event-grid">

            <?php if(mysqli_num_rows($events) > 0){ ?>
                <?php while($event = mysqli_fetch_assoc($events)){ ?>

                    <?php
                    $event_id = $event['id'];
                    $gallery_count = mysqli_fetch_assoc(mysqli_query($conn, "
                        SELECT COUNT(*) AS total FROM event_images WHERE event_id='$event_id'
                    "))['total'];
                    ?>

                    <div class="premium-event-card">

                        <div class="premium-event-img">
                            <img src="uploads/events/<?php echo $event['cover_image'] ? $event['cover_image'] : 'default-event.jpg'; ?>">
                            <span><?php echo $event['event_date'] ? date("d M Y", strtotime($event['event_date'])) : "Academy Event"; ?></span>
                        </div>

                        <div class="premium-event-body">
                            <h3><?php echo $event['title']; ?></h3>
                            <p><?php echo substr($event['description'], 0, 130); ?>...</p>

                            <div class="event-meta-box">
                                <strong><?php echo $gallery_count; ?></strong>
                                <span>Gallery Images</span>
                            </div>

                            <a href="event-detail.php?id=<?php echo $event['id']; ?>" class="btn-primary">
                                View Gallery
                            </a>
                        </div>

                    </div>

                <?php } ?>
            <?php } else { ?>
                <div class="empty-public">No events uploaded yet.</div>
            <?php } ?>

        </div>

    </div>
</section>

<?php include "includes/footer.php"; ?>