<?php include "includes/header.php"; ?>

<?php
$courses = mysqli_query($conn, "SELECT * FROM courses WHERE status='active' ORDER BY id ASC");
?>

<section class="page-banner">
    <div class="site-container">
        <h1>Our Courses</h1>
        <p>Explore complete learning programs at DreamLift Academy.</p>
    </div>
</section>

<section class="public-section">
    <div class="site-container">

        <div class="course-page-grid">

            <?php if(mysqli_num_rows($courses) > 0){ ?>
                <?php while($course = mysqli_fetch_assoc($courses)) { ?>

                    <div class="premium-course-card">

                        <div class="premium-course-img">
                            <img src="uploads/courses/<?php echo $course['image'] ? $course['image'] : 'default-course.jpg'; ?>">
                            <span><?php echo $course['level'] ? $course['level'] : 'Course'; ?></span>
                        </div>

                        <div class="premium-course-body">
                            <h3><?php echo $course['course_name']; ?></h3>

                            <p class="course-short">
                                <?php 
                                echo $course['short_description'] 
                                    ? $course['short_description'] 
                                    : substr($course['description'], 0, 120) . "..."; 
                                ?>
                            </p>

                            <div class="course-meta-grid">
                                <div>
                                    <small>Class</small>
                                    <strong><?php echo $course['class_for'] ? $course['class_for'] : 'All'; ?></strong>
                                </div>

                                <div>
                                    <small>Duration</small>
                                    <strong><?php echo $course['duration']; ?></strong>
                                </div>

                                <div>
                                    <small>Schedule</small>
                                    <strong><?php echo $course['schedule'] ? $course['schedule'] : 'Contact Office'; ?></strong>
                                </div>

                                <div>
                                    <small>Fees</small>
                                    <strong>₹<?php echo number_format($course['fees']); ?></strong>
                                </div>
                            </div>

                            <div class="course-card-actions">
                                <a href="course-detail.php?id=<?php echo $course['id']; ?>" class="btn-primary">View Details</a>
                                <a href="contact.php" class="btn-outline">Enquire</a>
                            </div>
                        </div>

                    </div>

                <?php } ?>
            <?php } else { ?>
                <div class="empty-public">No courses available right now.</div>
            <?php } ?>

        </div>

    </div>
</section>

<?php include "includes/footer.php"; ?>