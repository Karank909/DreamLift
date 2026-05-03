<?php
include "../../includes/auth_check.php";
include "../../config/db.php";
include "../../includes/functions.php";

$error = "";

if(isset($_POST['save'])){
    $title = cleanInput($_POST['title']);
    $subtitle = cleanInput($_POST['subtitle']);
    $button_text = cleanInput($_POST['button_text']);
    $button_link = cleanInput($_POST['button_link']);
    $status = cleanInput($_POST['status']);

    $image = uploadImage($_FILES['image'], "banners");

    $query = "INSERT INTO home_banners 
    (title, subtitle, image, button_text, button_link, status)
    VALUES 
    ('$title', '$subtitle', '$image', '$button_text', '$button_link', '$status')";

    if(mysqli_query($conn, $query)){
        header("Location: index.php");
        exit();
    }else{
        $error = "Failed to add banner: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Banner</title>
<link rel="stylesheet" href="../../public/assets/css/style.css">
</head>

<body>

<div class="admin-wrapper">
<?php include "../sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>Add Banner</h2>
        <p>Create homepage slider banner</p>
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
        <label>Title</label>
        <input type="text" name="title" placeholder="Start Your Journey" required>
    </div>

    <div class="form-group">
        <label>Subtitle</label>
        <input type="text" name="subtitle" placeholder="Join DreamLift Academy Today">
    </div>

    <div class="form-group">
        <label>Button Text</label>
        <input type="text" name="button_text" placeholder="Explore Courses">
    </div>

    <div class="form-group">
        <label>Button Link</label>
        <input type="text" name="button_link" placeholder="courses.php">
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
    <label>Banner Image</label>
    <input type="file" name="image" id="bannerImage" accept="image/*">

    <div class="image-preview-box banner-preview">
        <img id="bannerPreview" src="../../uploads/banners/default-banner.jpg">
    </div>

    <small>Recommended: 1600 × 600 px (wide banner)</small>
</div>

<button name="save" class="btn-primary">Save Banner</button>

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

previewImage("bannerImage", "bannerPreview");
</script>

</body>
</html>