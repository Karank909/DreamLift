<?php include "includes/header.php"; ?>

<?php
$notices = mysqli_query($conn, "
    SELECT * FROM notices 
    WHERE status='active' 
    ORDER BY is_important DESC, notice_date DESC, id DESC
");
?>

<section class="page-banner">
    <div class="site-container">
        <h1>Academy Notices</h1>
        <p>Important announcements and updates from DreamLift Academy.</p>
    </div>
</section>

<section class="public-section">
    <div class="site-container">

        <div class="notice-list">
            <?php if(mysqli_num_rows($notices) > 0){ ?>
                <?php while($notice = mysqli_fetch_assoc($notices)){ ?>
                    <div class="notice-item <?php echo $notice['is_important'] ? 'important-notice' : ''; ?>">
                        <?php if($notice['is_important']){ ?>
                            <span class="important-badge">Important</span>
                        <?php } ?>

                        <h3><?php echo $notice['title']; ?></h3>
                        <p><?php echo $notice['description']; ?></p>
                        <span><?php echo date("d M Y", strtotime($notice['notice_date'])); ?></span>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <div class="empty-public">No notices available yet.</div>
            <?php } ?>
        </div>

    </div>
</section>

<?php include "includes/footer.php"; ?>