<?php include "includes/header.php"; ?>

<?php
if(!isset($_GET['id']) || empty($_GET['id'])){
    header("Location: events.php");
    exit();
}

$id = (int) $_GET['id'];

$event = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT * FROM events 
    WHERE id='$id' AND status='active'
"));

if(!$event){
    header("Location: events.php");
    exit();
}

$gallery = mysqli_query($conn, "
    SELECT * FROM event_images 
    WHERE event_id='$id'
    ORDER BY id DESC
");
?>

<section class="page-banner">
    <div class="site-container">
        <h1><?php echo $event['title']; ?></h1>
        <p><?php echo $event['event_date'] ? date("d M Y", strtotime($event['event_date'])) : "Academy Event"; ?></p>
    </div>
</section>

<section class="public-section">
    <div class="site-container">

        <div class="event-detail-top">

            <div class="event-detail-cover">
                <img src="uploads/events/<?php echo $event['cover_image'] ? $event['cover_image'] : 'default-event.jpg'; ?>">
            </div>

            <div class="event-detail-info">
                <span class="event-date-badge">
                    <?php echo $event['event_date'] ? date("d M Y", strtotime($event['event_date'])) : "Academy Event"; ?>
                </span>

                <h2><?php echo $event['title']; ?></h2>

                <p><?php echo nl2br($event['description']); ?></p>

                <a href="events.php" class="btn-outline">← Back to Events</a>
            </div>

        </div>

    </div>
</section>

<section class="public-section light-bg">
    <div class="site-container">

        <div class="section-title">
            <h2>Event Gallery</h2>
            <p>Memorable moments from this event.</p>
        </div>

        <div class="event-gallery-grid">

            <?php if(mysqli_num_rows($gallery) > 0){ ?>
                <?php while($img = mysqli_fetch_assoc($gallery)){ ?>
                    <div class="event-gallery-card">
                        <img src="uploads/events/<?php echo $img['image']; ?>">

                        <?php if(!empty($img['caption'])){ ?>
                            <p><?php echo htmlspecialchars($img['caption']); ?></p>
                        <?php } ?>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <div class="empty-public">No gallery images uploaded for this event yet.</div>
            <?php } ?>

        </div>

    </div>
</section>

<?php include "includes/footer.php"; ?>