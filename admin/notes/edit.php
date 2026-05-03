<?php
include "../../includes/auth_check.php";
include "../../config/db.php";
include "../../includes/functions.php";

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = (int) $_GET['id'];

$note = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM notes WHERE id='$id'"));

if (!$note) {
    header("Location: index.php");
    exit();
}

$courses = mysqli_query($conn, "SELECT * FROM courses ORDER BY course_name ASC");

$error = "";

if (isset($_POST['update'])) {
    $course_id = cleanInput($_POST['course_id']);
    $material_type = cleanInput($_POST['material_type']);
    $title = cleanInput($_POST['title']);
    $description = cleanInput($_POST['description']);
    $status = cleanInput($_POST['status']);

    if (!empty($_FILES['thumbnail']['name'])) {
        $thumbnail = uploadImage($_FILES['thumbnail'], "notes_thumbnails");

        if ($thumbnail != "") {
            mysqli_query($conn, "UPDATE notes SET thumbnail='$thumbnail' WHERE id='$id'");
        }
    }

    if (!empty($_FILES['file_name']['name'])) {
        $new_file = uploadPDF($_FILES['file_name'], "notes");

        if ($new_file == "") {
            $error = "Please upload a valid PDF file.";
        } else {
            mysqli_query($conn, "UPDATE notes SET file_name='$new_file' WHERE id='$id'");
        }
    }

    if ($error == "") {
        $update = mysqli_query($conn, "
            UPDATE notes SET
            course_id='$course_id',
            material_type='$material_type',
            title='$title',
            description='$description',
            status='$status'
            WHERE id='$id'
        ");

        if ($update) {
            header("Location: index.php");
            exit();
        } else {
            $error = "Update failed: " . mysqli_error($conn);
        }
    }
}

$current_thumbnail = $note['thumbnail'] ? $note['thumbnail'] : 'default-notes.jpg';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Study Material</title>
    <link rel="stylesheet" href="../../public/assets/css/style.css">
</head>
<body>

<div class="admin-wrapper">

<?php include "../sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>Edit Study Material</h2>
        <p>Update notes, test questions or previous year paper</p>
    </div>
    <a href="index.php" class="btn-orange">← Back</a>
</div>

<div class="section-card">

<?php if ($error != "") { ?>
    <div class="alert-error"><?php echo $error; ?></div>
<?php } ?>

<form method="POST" enctype="multipart/form-data" class="admin-form">

<div class="form-grid">

    <div class="form-group">
        <label>Course</label>
        <select name="course_id" required>
            <option value="">Select Course</option>
            <?php while ($course = mysqli_fetch_assoc($courses)) { ?>
                <option value="<?php echo $course['id']; ?>" <?php if ($note['course_id'] == $course['id']) echo "selected"; ?>>
                    <?php echo $course['course_name']; ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="form-group">
        <label>Material Type</label>
        <select name="material_type" required>
            <option value="notes" <?php if ($note['material_type'] == 'notes') echo "selected"; ?>>Notes</option>
            <option value="test_questions" <?php if ($note['material_type'] == 'test_questions') echo "selected"; ?>>Test Questions</option>
            <option value="previous_year" <?php if ($note['material_type'] == 'previous_year') echo "selected"; ?>>Previous Year Paper</option>
        </select>
    </div>

    <div class="form-group">
        <label>Title</label>
        <input type="text" name="title" value="<?php echo htmlspecialchars($note['title']); ?>" required>
    </div>

    <div class="form-group">
        <label>Status</label>
        <select name="status">
            <option value="active" <?php if ($note['status'] == 'active') echo "selected"; ?>>Active</option>
            <option value="inactive" <?php if ($note['status'] == 'inactive') echo "selected"; ?>>Inactive</option>
        </select>
    </div>

</div>

<div class="form-group">
    <label>Change Thumbnail Image</label>
    <input type="file" name="thumbnail" id="thumbnailImage" accept="image/*">

    <div class="image-preview-box banner-preview">
        <img id="thumbnailPreview" src="../../uploads/notes_thumbnails/<?php echo htmlspecialchars($current_thumbnail); ?>">
    </div>

    <small>
        Current: <?php echo htmlspecialchars($current_thumbnail); ?> |
        Recommended: 1200 × 600 px
    </small>
</div>

<div class="form-group">
    <label>Change PDF File</label>
    <input type="file" name="file_name" accept="application/pdf">

    <small>
        Current:
        <?php if (!empty($note['file_name'])) { ?>
            <a target="_blank" href="../../uploads/notes/<?php echo htmlspecialchars($note['file_name']); ?>">
                <?php echo htmlspecialchars($note['file_name']); ?>
            </a>
        <?php } else { ?>
            No PDF uploaded
        <?php } ?>
    </small>
</div>

<div class="form-group">
    <label>Description</label>
    <textarea name="description" rows="5"><?php echo htmlspecialchars($note['description']); ?></textarea>
</div>

<button name="update" class="btn-primary">Update Material</button>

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
        }
    });
}

previewImage("thumbnailImage", "thumbnailPreview");
</script>

</body>
</html>