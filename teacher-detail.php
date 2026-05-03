<?php include "includes/header.php"; ?>

<?php
if (!isset($_GET['id'])) {
    header("Location: teachers.php");
    exit();
}

$id = (int) $_GET['id'];

$teacher = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM teachers WHERE id='$id' AND status='active'"));

if (!$teacher) {
    header("Location: teachers.php");
    exit();
}

$expertise = !empty($teacher['expertise']) ? explode("\n", $teacher['expertise']) : [];
$achievements = !empty($teacher['achievements']) ? explode("\n", $teacher['achievements']) : [];
?>

<section class="page-banner">
    <div class="site-container">
        <h1><?php echo $teacher['teacher_name']; ?></h1>
        <p>Teacher profile and experience details</p>
    </div>
</section>

<section class="public-section">
    <div class="site-container">

        <div class="premium-teacher-detail">

            <div class="teacher-detail-image">
                <img src="uploads/teachers/<?php echo $teacher['photo'] ? $teacher['photo'] : 'default-teacher.jpg'; ?>">
            </div>

            <div class="teacher-detail-content">

                <span class="teacher-subject"><?php echo $teacher['subject']; ?></span>

                <h2><?php echo $teacher['teacher_name']; ?></h2>

                <p class="teacher-detail-bio">
                    <?php echo $teacher['bio']; ?>
                </p>

                <div class="teacher-detail-grid">

                    <div>
                        <small>Qualification</small>
                        <strong><?php echo $teacher['qualification']; ?></strong>
                    </div>

                    <div>
                        <small>Experience</small>
                        <strong><?php echo $teacher['experience']; ?></strong>
                    </div>

                </div>

                <div class="course-detail-actions">
                    <a href="contact.php" class="btn-orange">Contact Academy</a>
                    <a href="teachers.php" class="btn-outline">← Back</a>
                </div>

            </div>

        </div>

    </div>
</section>

<section class="public-section light-bg">
    <div class="site-container">

        <div class="teacher-extra-grid">

            <div class="teacher-extra-card">
                <h3>Expertise</h3>

                <?php if (count($expertise) > 0) { ?>
                    <ul class="premium-list">
                        <?php foreach($expertise as $item) { ?>
                            <?php if(trim($item) != "") { ?>
                                <li><?php echo trim($item); ?></li>
                            <?php } ?>
                        <?php } ?>
                    </ul>
                <?php } else { ?>
                    <p>No expertise added yet.</p>
                <?php } ?>
            </div>

            <div class="teacher-extra-card">
                <h3>Achievements</h3>

                <?php if (count($achievements) > 0) { ?>
                    <ul class="premium-list">
                        <?php foreach($achievements as $item) { ?>
                            <?php if(trim($item) != "") { ?>
                                <li><?php echo trim($item); ?></li>
                            <?php } ?>
                        <?php } ?>
                    </ul>
                <?php } else { ?>
                    <p>No achievements added yet.</p>
                <?php } ?>
            </div>

        </div>

    </div>
</section>

<?php include "includes/footer.php"; ?>