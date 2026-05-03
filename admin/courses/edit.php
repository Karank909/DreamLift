<?php
include "../../includes/auth_check.php";
include "../../config/db.php";
include "../../includes/functions.php";

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = (int) $_GET['id'];

$course = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM courses WHERE id='$id'"));

if (!$course) {
    header("Location: index.php");
    exit();
}

$error = "";

if(isset($_POST['update'])){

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
    $status = cleanInput($_POST['status']);

    if (!empty($_FILES['image']['name'])) {
        $image = uploadImage($_FILES['image'], "courses");

        if ($image != "") {
            mysqli_query($conn, "UPDATE courses SET image='$image' WHERE id='$id'");
        }
    }

    $update = mysqli_query($conn, "
        UPDATE courses SET
        course_name='$name',
        level='$level',
        class_for='$class_for',
        duration='$duration',
        fees='$fees',
        short_description='$short_description',
        description='$description',
        features='$features',
        syllabus='$syllabus',
        eligibility='$eligibility',
        schedule='$schedule',
        status='$status'
        WHERE id='$id'
    ");

    if($update){
        header("Location: index.php");
        exit();
    }else{
        $error = "Failed to update course: " . mysqli_error($conn);
    }
}

$current_image = $course['image'] ? $course['image'] : 'default-course.jpg';
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Course</title>
<link rel="stylesheet" href="../../public/assets/css/style.css">
</head>

<body>

<div class="admin-wrapper">

<?php include "../sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>Edit Course</h2>
        <p>Update complete course details and preview image before saving</p>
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
            <input type="text" name="course_name" value="<?php echo htmlspecialchars($course['course_name']); ?>" required>
        </div>

        <div class="form-group">
            <label>Level</label>
            <input type="text" name="level" value="<?php echo htmlspecialchars($course['level']); ?>" placeholder="Foundation / Board / Competitive">
        </div>

        <div class="form-group">
            <label>Class For</label>
            <input type="text" name="class_for" value="<?php echo htmlspecialchars($course['class_for']); ?>" placeholder="Class 8, Class 9, Class 10">
        </div>

        <div class="form-group">
            <label>Duration</label>
            <input type="text" name="duration" value="<?php echo htmlspecialchars($course['duration']); ?>">
        </div>

        <div class="form-group">
            <label>Fees</label>
            <input type="number" name="fees" value="<?php echo htmlspecialchars($course['fees']); ?>" required>
        </div>

        <div class="form-group">
            <label>Batch Schedule</label>
            <input type="text" name="schedule" value="<?php echo htmlspecialchars($course['schedule']); ?>" placeholder="Mon-Sat, 8:00 AM - 10:00 AM">
        </div>

        <div class="form-group">
            <label>Eligibility</label>
            <input type="text" name="eligibility" value="<?php echo htmlspecialchars($course['eligibility']); ?>">
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status">
                <option value="active" <?php if($course['status'] == 'active') echo "selected"; ?>>Active</option>
                <option value="inactive" <?php if($course['status'] == 'inactive') echo "selected"; ?>>Inactive</option>
            </select>
        </div>

    </div>

    <div class="form-group">
        <label>Change Course Image</label>
        <input type="file" name="image" id="courseImage" accept="image/*">

        <div class="image-preview-box banner-preview">
            <img id="coursePreview" src="../../uploads/courses/<?php echo htmlspecialchars($current_image); ?>">
        </div>

        <small>
            Current: <?php echo htmlspecialchars($current_image); ?> |
            Recommended size: 1200 × 600 px
        </small>
    </div>

    <div class="form-group">
        <label>Short Description</label>
        <textarea name="short_description" rows="3"><?php echo htmlspecialchars($course['short_description']); ?></textarea>
    </div>

    <div class="form-group">
        <label>Full Description</label>
        <textarea name="description" rows="5"><?php echo htmlspecialchars($course['description']); ?></textarea>
    </div>

    <div class="form-group">
        <label>Course Features</label>
        <textarea name="features" rows="5"><?php echo htmlspecialchars($course['features']); ?></textarea>
    </div>

    <div class="form-group">
        <label>Syllabus / Topics Covered</label>
        <textarea name="syllabus" rows="5"><?php echo htmlspecialchars($course['syllabus']); ?></textarea>
    </div>

    <button name="update" class="btn-primary">Update Course</button>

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