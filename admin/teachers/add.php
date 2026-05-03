<?php
include "../../includes/auth_check.php";
include "../../config/db.php";
include "../../includes/functions.php";

$error = "";

if (isset($_POST['save'])) {
    $teacher_name = cleanInput($_POST['teacher_name']);
    $subject = cleanInput($_POST['subject']);
    $qualification = cleanInput($_POST['qualification']);
    $experience = cleanInput($_POST['experience']);
    $short_bio = cleanInput($_POST['short_bio']);
    $bio = cleanInput($_POST['bio']);
    $expertise = cleanInput($_POST['expertise']);
    $achievements = cleanInput($_POST['achievements']);
    $display_order = cleanInput($_POST['display_order']);

    $photo = uploadImage($_FILES['photo'], "teachers");

    $query = "INSERT INTO teachers 
    (teacher_name, subject, qualification, experience, photo, short_bio, bio, expertise, achievements, display_order)
    VALUES 
    ('$teacher_name', '$subject', '$qualification', '$experience', '$photo', '$short_bio', '$bio', '$expertise', '$achievements', '$display_order')";

    if (mysqli_query($conn, $query)) {
        header("Location: index.php");
        exit();
    } else {
        $error = "Failed to add teacher: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Teacher</title>
    <link rel="stylesheet" href="../../public/assets/css/style.css">
</head>
<body>

<div class="admin-wrapper">
<?php include "../sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>Add Teacher</h2>
        <p>Add teacher profile with image preview</p>
    </div>
    <a href="index.php" class="btn-orange">← Back</a>
</div>

<div class="section-card">

<?php if ($error != "") { ?>
    <div class="alert-error"><?php echo $error; ?></div>
<?php } ?>

<form method="POST" enctype="multipart/form-data" class="admin-form">

    <h3>Basic Teacher Details</h3>
    <br>

    <div class="form-grid">
        <div class="form-group">
            <label>Teacher Name</label>
            <input type="text" name="teacher_name" required>
        </div>

        <div class="form-group">
            <label>Subject</label>
            <input type="text" name="subject" required>
        </div>

        <div class="form-group">
            <label>Qualification</label>
            <input type="text" name="qualification">
        </div>

        <div class="form-group">
            <label>Experience</label>
            <input type="text" name="experience" placeholder="5 Years">
        </div>

        <div class="form-group">
            <label>Display Order</label>
            <input type="number" name="display_order" value="0">
        </div>
    </div>

    <div class="form-group">
        <label>Teacher Photo</label>
        <input type="file" name="photo" id="teacherPhoto" accept="image/*">

        <div class="image-preview-box portrait-preview">
            <img id="teacherPreview" src="../../uploads/teachers/default-teacher.jpg">
        </div>

        <small>Recommended: portrait image. Face should be in upper center.</small>
    </div>

    <div class="form-group">
        <label>Short Bio</label>
        <textarea name="short_bio" rows="3" placeholder="Short intro shown on teacher cards"></textarea>
    </div>

    <div class="form-group">
        <label>Full Bio</label>
        <textarea name="bio" rows="5"></textarea>
    </div>

    <div class="form-group">
        <label>Expertise</label>
        <textarea name="expertise" rows="5" placeholder="Example:&#10;Algebra and Geometry&#10;Board exam preparation&#10;Doubt solving"></textarea>
    </div>

    <div class="form-group">
        <label>Achievements</label>
        <textarea name="achievements" rows="5" placeholder="Example:&#10;Guided 500+ students&#10;10+ years teaching experience"></textarea>
    </div>

    <button name="save" class="btn-primary">Save Teacher</button>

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

previewImage("teacherPhoto", "teacherPreview");
</script>

</body>
</html>