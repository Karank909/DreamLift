<?php
include "../../includes/auth_check.php";
include "../../config/db.php";
include "../../includes/functions.php";

$error = "";

if(isset($_POST['save'])){

    $name = cleanInput($_POST['course_name']);
    $level = cleanInput($_POST['level']);
    $class_for = cleanInput($_POST['class_for']);
    $duration = cleanInput($_POST['duration']);
    $fees = cleanInput($_POST['fees']);
    $short_description = cleanInput($_POST['short_description']);
    $description = cleanInput($_POST['description']);
    $features = cleanInput($_POST['features']);
    $syllabus = cleanInput($_POST['syllabus']);
    $eligibility = cleanInput($_POST['eligibility']);
    $schedule = cleanInput($_POST['schedule']);

    $image = uploadImage($_FILES['image'], "courses");

    $query = "INSERT INTO courses 
    (course_name, level, class_for, duration, fees, short_description, description, features, syllabus, eligibility, schedule, image)
    VALUES 
    ('$name', '$level', '$class_for', '$duration', '$fees', '$short_description', '$description', '$features', '$syllabus', '$eligibility', '$schedule', '$image')";

    if(mysqli_query($conn, $query)){
        header("Location: index.php");
        exit();
    }else{
        $error = "Failed to add course: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Course</title>
<link rel="stylesheet" href="../../public/assets/css/style.css">
</head>

<body>

<div class="admin-wrapper">

<?php include "../sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>Add Course</h2>
        <p>Add complete course details for public website and student admission</p>
    </div>
    <a href="index.php" class="btn-orange">← Back</a>
</div>

<div class="section-card">

<?php if($error!=""){ ?>
<div class="alert-error"><?php echo $error; ?></div>
<?php } ?>

<form method="POST" enctype="multipart/form-data" class="admin-form">

    <h3>Basic Course Details</h3>
    <br>

    <div class="form-grid">

        <div class="form-group">
            <label>Course Name</label>
            <input type="text" name="course_name" placeholder="Class 10 Board Preparation" required>
        </div>

        <div class="form-group">
            <label>Level</label>
            <input type="text" name="level" placeholder="Foundation / Board / Competitive">
        </div>

        <div class="form-group">
            <label>Class For</label>
            <input type="text" name="class_for" placeholder="Class 8, Class 9, Class 10">
        </div>

        <div class="form-group">
            <label>Duration</label>
            <input type="text" name="duration" placeholder="1 Year / 6 Months">
        </div>

        <div class="form-group">
            <label>Fees</label>
            <input type="number" name="fees" placeholder="18000" required>
        </div>

        <div class="form-group">
            <label>Batch Schedule</label>
            <input type="text" name="schedule" placeholder="Mon-Sat, 8:00 AM - 10:00 AM">
        </div>

        <div class="form-group">
            <label>Eligibility</label>
            <input type="text" name="eligibility" placeholder="Students studying in Class 10">
        </div>

    </div>

    <div class="form-group">
        <label>Course Image</label>
        <input type="file" name="image" id="courseImage" accept="image/*">

        <div class="image-preview-box banner-preview">
            <img id="coursePreview" src="../../uploads/courses/default-course.jpg">
        </div>

        <small>Recommended size: 1200 × 600 px. Image will be cropped from center.</small>
    </div>

    <div class="form-group">
        <label>Short Description</label>
        <textarea name="short_description" rows="3" placeholder="Short intro shown on course cards"></textarea>
    </div>

    <div class="form-group">
        <label>Full Description</label>
        <textarea name="description" rows="5" placeholder="Full course details"></textarea>
    </div>

    <div class="form-group">
        <label>Course Features</label>
        <textarea name="features" rows="5" placeholder="Example:&#10;Concept-based learning&#10;Weekly tests&#10;Doubt clearing sessions"></textarea>
    </div>

    <div class="form-group">
        <label>Syllabus / Topics Covered</label>
        <textarea name="syllabus" rows="5" placeholder="Example:&#10;Mathematics: Algebra, Geometry&#10;Science: Physics, Chemistry, Biology"></textarea>
    </div>

    <button name="save" class="btn-primary">Save Course</button>

</form>

</div>

</main>
</div>

<script>
function previewImage(inputId, previewId) {
    const input = document.getElementById(inputId);
    const preview = document.getElementById(previewId);

    if (!input || !preview) return;

    input.addEventListener("change", function () {
        const file = this.files[0];

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = "block";
        }
    });
}

previewImage("courseImage", "coursePreview");
</script>

</body>
</html>