<?php
include "../../includes/auth_check.php";
include "../../config/db.php";
include "../../includes/functions.php";

$courses = mysqli_query($conn, "SELECT * FROM courses ORDER BY course_name ASC");

$error = "";

if(isset($_POST['save'])){

    $course_id = cleanInput($_POST['course_id']);
    $material_type = cleanInput($_POST['material_type']);
    $title = cleanInput($_POST['title']);
    $description = cleanInput($_POST['description']);
    $status = cleanInput($_POST['status']);

    $thumbnail = uploadImage($_FILES['thumbnail'], "notes_thumbnails");
    $file = uploadPDF($_FILES['file_name'], "notes");

    if($file == ""){
        $error = "Please upload a valid PDF file.";
    } else {
        mysqli_query($conn, "
            INSERT INTO notes (course_id, material_type, title, thumbnail, description, file_name, status)
            VALUES ('$course_id', '$material_type', '$title', '$thumbnail', '$description', '$file', '$status')
        ");

        header("Location: index.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Study Material</title>
<link rel="stylesheet" href="../../public/assets/css/style.css">
</head>

<body>
<div class="admin-wrapper">
<?php include "../sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>Add Study Material</h2>
        <p>Add notes, test questions or previous year paper</p>
    </div>
    <a href="index.php" class="btn-orange">← Back</a>
</div>

<div class="section-card">

<?php if($error!=""){ ?>
<div class="alert-error"><?php echo $error; ?></div>
<?php } ?>

<form method="POST" enctype="multipart/form-data" class="admin-form">

<div class="form-grid">

    <div class="form-group">
        <label>Course</label>
        <select name="course_id" required>
            <option value="">Select Course</option>
            <?php while($c=mysqli_fetch_assoc($courses)){ ?>
                <option value="<?php echo $c['id']; ?>"><?php echo $c['course_name']; ?></option>
            <?php } ?>
        </select>
    </div>

    <div class="form-group">
        <label>Material Type</label>
        <select name="material_type" required>
            <option value="notes">Notes</option>
            <option value="test_questions">Test Questions</option>
            <option value="previous_year">Previous Year Paper</option>
        </select>
    </div>

    <div class="form-group">
        <label>Title</label>
        <input type="text" name="title" placeholder="Chapter 1 Notes / Unit Test Paper" required>
    </div>

    <div class="form-group">
        <label>Status</label>
        <select name="status">
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </select>
    </div>

</div>

<div class="form-group">
    <label>Thumbnail Image</label>
    <input type="file" name="thumbnail" id="thumbnailImage" accept="image/*">

    <div class="image-preview-box banner-preview">
        <img id="thumbnailPreview" src="../../uploads/notes_thumbnails/default-notes.jpg">
    </div>

    <small>Recommended: 1200 × 600 px</small>
</div>

<div class="form-group">
    <label>PDF File</label>
    <input type="file" name="file_name" accept="application/pdf" required>
</div>

<div class="form-group">
    <label>Description</label>
    <textarea name="description" rows="5" placeholder="Write short description about this material..."></textarea>
</div>

<button name="save" class="btn-primary">Save Material</button>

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