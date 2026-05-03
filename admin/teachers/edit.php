<?php
include "../../includes/auth_check.php";
include "../../config/db.php";
include "../../includes/functions.php";

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = (int) $_GET['id'];

$teacher = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM teachers WHERE id='$id'"));

if (!$teacher) {
    header("Location: index.php");
    exit();
}

$error = "";

if (isset($_POST['update'])) {
    $teacher_name = cleanInput($_POST['teacher_name']);
    $subject = cleanInput($_POST['subject']);
    $qualification = cleanInput($_POST['qualification']);
    $experience = cleanInput($_POST['experience']);
    $short_bio = cleanInput($_POST['short_bio']);
    $bio = cleanInput($_POST['bio']);
    $expertise = cleanInput($_POST['expertise']);
    $achievements = cleanInput($_POST['achievements']);
    $display_order = cleanInput($_POST['display_order']);
    $status = cleanInput($_POST['status']);

    if (!empty($_FILES['photo']['name'])) {
        $photo = uploadImage($_FILES['photo'], "teachers");

        if ($photo != "") {
            mysqli_query($conn, "UPDATE teachers SET photo='$photo' WHERE id='$id'");
        }
    }

    $update = mysqli_query($conn, "
        UPDATE teachers SET
        teacher_name='$teacher_name',
        subject='$subject',
        qualification='$qualification',
        experience='$experience',
        short_bio='$short_bio',
        bio='$bio',
        expertise='$expertise',
        achievements='$achievements',
        display_order='$display_order',
        status='$status'
        WHERE id='$id'
    ");

    if ($update) {
        header("Location: index.php");
        exit();
    } else {
        $error = "Failed to update teacher: " . mysqli_error($conn);
    }
}

$current_photo = $teacher['photo'] ? $teacher['photo'] : 'default-teacher.jpg';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Teacher</title>
    <link rel="stylesheet" href="../../public/assets/css/style.css">
</head>
<body>

<div class="admin-wrapper">
<?php include "../sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>Edit Teacher</h2>
        <p>Update teacher details and preview photo before saving</p>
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
            <input type="text" name="teacher_name" value="<?php echo htmlspecialchars($teacher['teacher_name']); ?>" required>
        </div>

        <div class="form-group">
            <label>Subject</label>
            <input type="text" name="subject" value="<?php echo htmlspecialchars($teacher['subject']); ?>" required>
        </div>

        <div class="form-group">
            <label>Qualification</label>
            <input type="text" name="qualification" value="<?php echo htmlspecialchars($teacher['qualification']); ?>">
        </div>

        <div class="form-group">
            <label>Experience</label>
            <input type="text" name="experience" value="<?php echo htmlspecialchars($teacher['experience']); ?>">
        </div>

        <div class="form-group">
            <label>Display Order</label>
            <input type="number" name="display_order" value="<?php echo htmlspecialchars($teacher['display_order']); ?>">
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status">
                <option value="active" <?php if ($teacher['status'] == 'active') echo "selected"; ?>>Active</option>
                <option value="inactive" <?php if ($teacher['status'] == 'inactive') echo "selected"; ?>>Inactive</option>
            </select>
        </div>
    </div>

    <div class="form-group">
        <label>Change Teacher Photo</label>
        <input type="file" name="photo" id="teacherPhoto" accept="image/*">

        <div class="image-preview-box portrait-preview">
            <img id="teacherPreview" src="../../uploads/teachers/<?php echo htmlspecialchars($current_photo); ?>">
        </div>

        <small>
            Current: <?php echo htmlspecialchars($current_photo); ?> |
            Recommended: portrait image, face in upper center.
        </small>
    </div>

    <div class="form-group">
        <label>Short Bio</label>
        <textarea name="short_bio" rows="3"><?php echo htmlspecialchars($teacher['short_bio']); ?></textarea>
    </div>

    <div class="form-group">
        <label>Full Bio</label>
        <textarea name="bio" rows="5"><?php echo htmlspecialchars($teacher['bio']); ?></textarea>
    </div>

    <div class="form-group">
        <label>Expertise</label>
        <textarea name="expertise" rows="5"><?php echo htmlspecialchars($teacher['expertise']); ?></textarea>
    </div>

    <div class="form-group">
        <label>Achievements</label>
        <textarea name="achievements" rows="5"><?php echo htmlspecialchars($teacher['achievements']); ?></textarea>
    </div>

    <button name="update" class="btn-primary">Update Teacher</button>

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