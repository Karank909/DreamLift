<?php
include "../../includes/auth_check.php";
include "../../config/db.php";
include "../../includes/functions.php";

$error = "";

if(isset($_POST['save'])){
    $student_name = cleanInput($_POST['student_name']);
    $class_name = cleanInput($_POST['class_name']);
    $marks = cleanInput($_POST['marks']);
    $achievement = cleanInput($_POST['achievement']);
    $status = cleanInput($_POST['status']);

    $photo = uploadImage($_FILES['photo'], "toppers");

    $query = "INSERT INTO toppers 
    (student_name, class_name, marks, achievement, photo, status)
    VALUES 
    ('$student_name', '$class_name', '$marks', '$achievement', '$photo', '$status')";

    if(mysqli_query($conn, $query)){
        header("Location: index.php");
        exit();
    } else {
        $error = "Failed to add topper: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Topper</title>
<link rel="stylesheet" href="../../public/assets/css/style.css">
</head>

<body>

<div class="admin-wrapper">
<?php include "../sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>Add Topper</h2>
        <p>Add topper student for homepage</p>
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
        <label>Student Name</label>
        <input type="text" name="student_name" required>
    </div>

    <div class="form-group">
        <label>Class</label>
        <input type="text" name="class_name" placeholder="Class 10">
    </div>

    <div class="form-group">
        <label>Marks / Percentage</label>
        <input type="text" name="marks" placeholder="95%">
    </div>

    <div class="form-group">
        <label>Achievement</label>
        <input type="text" name="achievement" placeholder="School Topper / Rank 1">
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
    <label>Student Photo</label>
    <input type="file" name="photo" id="topperPhoto" accept="image/*">

    <div class="image-preview-box portrait-preview">
        <img id="topperPreview" src="../../uploads/toppers/default-topper.jpg">
    </div>

    <small>Recommended: portrait photo, face in upper center.</small>
</div>

<button name="save" class="btn-primary">Save Topper</button>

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

previewImage("topperPhoto", "topperPreview");
</script>

</body>
</html>