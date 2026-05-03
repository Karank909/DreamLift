<?php include "includes/header.php"; ?>

<?php
$banners = mysqli_query($conn, "SELECT * FROM home_banners WHERE status='active' ORDER BY id DESC LIMIT 3");
$courses = mysqli_query($conn, "SELECT * FROM courses WHERE status='active' ORDER BY id ASC LIMIT 3");
$teachers = mysqli_query($conn, "SELECT * FROM teachers WHERE status='active' ORDER BY id ASC LIMIT 4");
$toppers = mysqli_query($conn, "SELECT * FROM toppers WHERE status='active' ORDER BY id DESC LIMIT 4");
$notices = mysqli_query($conn, "SELECT * FROM notices WHERE status='active' ORDER BY id DESC LIMIT 3");

$banner_count = mysqli_num_rows($banners);
$course_count = mysqli_num_rows($courses);
$teacher_count = mysqli_num_rows($teachers);
$topper_count = mysqli_num_rows($toppers);
$notice_count = mysqli_num_rows($notices);
?>

<section class="home-hero-premium">

    <?php if($banner_count > 0){ ?>
        <?php $banner = mysqli_fetch_assoc($banners); ?>
        <div class="home-hero-bg" style="background-image: url('uploads/banners/<?php echo $banner['image'] ? $banner['image'] : 'default-banner.jpg'; ?>');"></div>
    <?php } else { ?>
        <div class="home-hero-bg default-hero-bg"></div>
    <?php } ?>

    <div class="home-hero-overlay"></div>

    <div class="site-container home-hero-grid">

        <div class="home-hero-content">
            <span class="hero-badge">Welcome to DreamLift Academy</span>

            <?php if($banner_count > 0){ ?>
                <h1><?php echo htmlspecialchars($banner['title']); ?></h1>
                <p><?php echo htmlspecialchars($banner['subtitle']); ?></p>

                <?php if(!empty($banner['button_text'])){ ?>
                    <a href="<?php echo htmlspecialchars($banner['button_link']); ?>" class="btn-primary">
                        <?php echo htmlspecialchars($banner['button_text']); ?>
                    </a>
                <?php } else { ?>
                    <a href="courses.php" class="btn-primary">Explore Courses</a>
                <?php } ?>

            <?php } else { ?>
                <h1>Build Your Future With Smart Learning</h1>
                <p>
                    DreamLift Academy helps students grow with expert teachers, structured courses,
                    study material, test papers, notices, events and complete academic support.
                </p>

                <div class="hero-actions">
                    <a href="courses.php" class="btn-primary">Explore Courses</a>
                    <a href="contact.php" class="btn-outline">Contact Us</a>
                </div>
            <?php } ?>
        </div>

       <div class="home-logo-card">

    <img src="public/assets/images/logo/logo.png" alt="logo">

    <div>
        <h3>DreamLift Academy</h3>
        <p>Learn • Grow • Succeed</p>
    </div>

</div>
    </div>
</section>

<section class="public-section stats-section">
    <div class="site-container stats-grid">
        <div class="stat-card">
            <h2>500+</h2>
            <p>Students Guided</p>
        </div>

        <div class="stat-card">
            <h2>10+</h2>
            <p>Courses</p>
        </div>

        <div class="stat-card">
            <h2>5+</h2>
            <p>Expert Teachers</p>
        </div>

        <div class="stat-card">
            <h2>100%</h2>
            <p>Learning Support</p>
        </div>
    </div>
</section>

<section class="public-section">
    <div class="site-container">
        <div class="section-title">
            <span class="section-subtitle">Our Programs</span>
            <h2>Popular Courses</h2>
            <p>Choose the right course for strong academic growth.</p>
        </div>

        <?php if($course_count > 0){ ?>
            <div class="home-course-grid">
                <?php while($course = mysqli_fetch_assoc($courses)) { ?>
                    <div class="home-course-card">
                        <img src="uploads/courses/<?php echo $course['image'] ? $course['image'] : 'default-course.jpg'; ?>">

                        <div class="home-course-body">
                            <span><?php echo $course['level'] ? htmlspecialchars($course['level']) : 'Course'; ?></span>
                            <h3><?php echo htmlspecialchars($course['course_name']); ?></h3>

                            <p>
                                <?php 
                                echo !empty($course['short_description']) 
                                    ? htmlspecialchars(substr($course['short_description'], 0, 100)) 
                                    : htmlspecialchars(substr($course['description'], 0, 100)); 
                                ?>...
                            </p>

                            <div class="home-course-meta">
                                <strong>₹<?php echo number_format($course['fees']); ?></strong>
                                <small><?php echo htmlspecialchars($course['duration']); ?></small>
                            </div>

                            <a href="course-detail.php?id=<?php echo $course['id']; ?>" class="btn-primary">View Details</a>
                        </div>
                    </div>
                <?php } ?>
            </div>
        <?php } else { ?>
            <div class="empty-public">Courses will be available soon.</div>
        <?php } ?>
    </div>
</section>

<?php if($topper_count > 0){ ?>
<section class="public-section light-bg">
    <div class="site-container">
        <div class="section-title">
            <span class="section-subtitle">Achievements</span>
            <h2>Our Topper Students</h2>
            <p>Celebrating the success of our hardworking students.</p>
        </div>

        <div class="home-topper-grid">
            <?php while($topper = mysqli_fetch_assoc($toppers)) { ?>
                <div class="home-topper-card">
                    <img src="uploads/toppers/<?php echo $topper['photo'] ? $topper['photo'] : 'default-topper.jpg'; ?>">
                    <h3><?php echo htmlspecialchars($topper['student_name']); ?></h3>
                    <p><?php echo htmlspecialchars($topper['class_name']); ?></p>
                    <strong><?php echo htmlspecialchars($topper['marks']); ?></strong>
                    <span><?php echo htmlspecialchars($topper['achievement']); ?></span>
                </div>
            <?php } ?>
        </div>
    </div>
</section>
<?php } ?>

<section class="public-section">
    <div class="site-container">
        <div class="section-title">
            <span class="section-subtitle">Faculty</span>
            <h2>Meet Our Teachers</h2>
            <p>Experienced teachers for better guidance and learning.</p>
        </div>

        <?php if($teacher_count > 0){ ?>
            <div class="home-teacher-grid">
                <?php while($teacher = mysqli_fetch_assoc($teachers)) { ?>
                    <div class="home-teacher-card">
                        <img src="uploads/teachers/<?php echo $teacher['photo'] ? $teacher['photo'] : 'default-teacher.jpg'; ?>">
                        <h3><?php echo htmlspecialchars($teacher['teacher_name']); ?></h3>
                       <div class="teacher-card-actions">
    <p><?php echo htmlspecialchars($teacher['subject']); ?></p>
    <a href="teacher-detail.php?id=<?php echo $teacher['id']; ?>">View Profile</a>
</div>
                    </div>
                <?php } ?>
            </div>
        <?php } else { ?>
            <div class="empty-public">Teacher profiles will be updated soon.</div>
        <?php } ?>
    </div>
</section>

<section class="public-section light-bg">
    <div class="site-container">
        <div class="section-title">
            <span class="section-subtitle">Updates</span>
            <h2>Latest Notices</h2>
            <p>Stay updated with important academy announcements.</p>
        </div>

        <?php if($notice_count > 0){ ?>
            <div class="notice-list">
                <?php while($notice = mysqli_fetch_assoc($notices)) { ?>
                    <div class="notice-item">
                        <h3><?php echo htmlspecialchars($notice['title']); ?></h3>
                        <p><?php echo htmlspecialchars($notice['description']); ?></p>
                        <span><?php echo date("d M Y", strtotime($notice['notice_date'])); ?></span>
                    </div>
                <?php } ?>
            </div>
        <?php } else { ?>
            <div class="empty-public">No notices available right now.</div>
        <?php } ?>
    </div>
</section>

<section class="home-cta-section">
    <div class="site-container home-cta-box">
        <div>
            <h2>Ready to start your learning journey?</h2>
            <p>Contact DreamLift Academy for admission, course details and batch timing.</p>
        </div>
        <a href="contact.php" class="btn-orange">Contact Now</a>
    </div>
</section>

<?php include "includes/footer.php"; ?>