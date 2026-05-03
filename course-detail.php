<?php include "includes/header.php"; ?>

<?php
if (!isset($_GET['id'])) {
    header("Location: courses.php");
    exit();
}

$id = (int) $_GET['id'];

$course = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM courses WHERE id='$id' AND status='active'"));

if (!$course) {
    header("Location: courses.php");
    exit();
}

$features = !empty($course['features']) ? explode("\n", $course['features']) : [];
$syllabus = !empty($course['syllabus']) ? explode("\n", $course['syllabus']) : [];
?>

<section class="page-banner">
    <div class="site-container">
        <h1><?php echo $course['course_name']; ?></h1>
        <p>Complete course details, schedule and admission information</p>
    </div>
</section>

<section class="public-section">
    <div class="site-container">

        <div class="premium-course-detail">

            <div class="course-detail-image">
                <img src="uploads/courses/<?php echo $course['image'] ? $course['image'] : 'default-course.jpg'; ?>">
                <span><?php echo $course['level'] ? $course['level'] : 'Course'; ?></span>
            </div>

            <div class="course-detail-content">
                <h2><?php echo $course['course_name']; ?></h2>

                <p class="detail-desc">
                    <?php echo $course['description']; ?>
                </p>

                <div class="detail-meta-grid">
                    <div>
                        <small>Class For</small>
                        <strong><?php echo $course['class_for'] ? $course['class_for'] : 'All Students'; ?></strong>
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
                        <small>Course Fee</small>
                        <strong>₹<?php echo number_format($course['fees']); ?></strong>
                    </div>

                    <div>
                        <small>Eligibility</small>
                        <strong><?php echo $course['eligibility'] ? $course['eligibility'] : 'Contact Office'; ?></strong>
                    </div>

                    <div>
                        <small>Study Notes</small>
                        <strong>Student Panel Only</strong>
                    </div>
                </div>

                <div class="course-info-box">
                    Notes and study material are available only for enrolled students through the Student Panel.
                </div>

                <div class="course-detail-actions">
                    <a href="contact.php" class="btn-orange">Contact for Admission</a>
                    <a href="courses.php" class="btn-outline">← Back to Courses</a>
                </div>
            </div>

        </div>

    </div>
</section>

<section class="public-section light-bg">
    <div class="site-container">

        <div class="course-extra-grid">

            <div class="course-extra-card">
                <h3>Course Features</h3>

                <?php if (count($features) > 0) { ?>
                    <ul class="premium-list">
                        <?php foreach($features as $feature) { ?>
                            <?php if(trim($feature) != "") { ?>
                                <li><?php echo trim($feature); ?></li>
                            <?php } ?>
                        <?php } ?>
                    </ul>
                <?php } else { ?>
                    <p>No features added yet.</p>
                <?php } ?>
            </div>

            <div class="course-extra-card">
                <h3>Syllabus / Topics Covered</h3>

                <?php if (count($syllabus) > 0) { ?>
                    <ul class="premium-list">
                        <?php foreach($syllabus as $topic) { ?>
                            <?php if(trim($topic) != "") { ?>
                                <li><?php echo trim($topic); ?></li>
                            <?php } ?>
                        <?php } ?>
                    </ul>
                <?php } else { ?>
                    <p>No syllabus added yet.</p>
                <?php } ?>
            </div>

        </div>

    </div>
</section>

<?php include "includes/footer.php"; ?>