<?php include "includes/header.php"; ?>

<?php
$teachers = mysqli_query($conn, "
    SELECT * FROM teachers 
    WHERE status='active' 
    ORDER BY display_order ASC, id ASC
");
?>

<section class="page-banner">
    <div class="site-container">
        <h1>Our Teachers</h1>
        <p>Meet the experienced faculty members of DreamLift Academy.</p>
    </div>
</section>

<section class="public-section">
    <div class="site-container">

        <div class="premium-teacher-grid">

            <?php if(mysqli_num_rows($teachers) > 0){ ?>
                <?php while($teacher = mysqli_fetch_assoc($teachers)) { ?>

                    <div class="premium-teacher-card">

                        <div class="teacher-img-wrap">
                            <img src="uploads/teachers/<?php echo $teacher['photo'] ? $teacher['photo'] : 'default-teacher.jpg'; ?>">
                        </div>

                        <div class="premium-teacher-body">
                            <span class="teacher-subject"><?php echo $teacher['subject']; ?></span>

                            <h3><?php echo $teacher['teacher_name']; ?></h3>

                            <p class="teacher-qualification">
                                <?php echo $teacher['qualification']; ?>
                            </p>

                            <p class="teacher-short">
                                <?php 
                                echo $teacher['short_bio'] 
                                    ? $teacher['short_bio'] 
                                    : substr($teacher['bio'], 0, 100) . "..."; 
                                ?>
                            </p>

                            <div class="teacher-meta">
                                <strong><?php echo $teacher['experience']; ?></strong>
                                <span>Experience</span>
                            </div>

                            <a href="teacher-detail.php?id=<?php echo $teacher['id']; ?>" class="btn-primary">
                                View Profile
                            </a>
                        </div>

                    </div>

                <?php } ?>
            <?php } else { ?>
                <div class="empty-public">No teachers available right now.</div>
            <?php } ?>

        </div>

    </div>
</section>

<?php include "includes/footer.php"; ?>