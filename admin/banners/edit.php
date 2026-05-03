<?php
include "../../includes/auth_check.php";
include "../../config/db.php";
include "../../includes/functions.php";

if(!isset($_GET['id']) || empty($_GET['id'])){
    header("Location: index.php");
    exit();
}

$id = (int) $_GET['id'];

$banner = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM home_banners WHERE id='$id'"));

if(!$banner){
    header("Location: index.php");
    exit();
}

$error = "";

if(isset($_POST['update'])){
    $title = cleanInput($_POST['title']);
    $subtitle = cleanInput($_POST['subtitle']);
    $button_text = cleanInput($_POST['button_text']);
    $button_link = cleanInput($_POST['button_link']);
    $status = cleanInput($_POST['status']);

    if(!empty($_FILES['image']['name'])){
        $image = uploadImage($_FILES['image'], "banners");

        if($image != ""){
            mysqli_query($conn, "UPDATE home_banners SET image='$image' WHERE id='$id'");
        }
    }

    $update = mysqli_query($conn, "
        UPDATE home_banners SET
        title='$title',
        subtitle='$subtitle',
        button_text='$button_text',
        button_link='$button_link',
        status='$status'
        WHERE id='$id'
    ");

    if($update){
        header("Location: index.php");
        exit();
    }else{
        $error = "Failed to update banner: " . mysqli_error($conn);
    }
}

$current_image = $banner['image'] ? $banner['image'] : 'default-banner.jpg';
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Banner</title>
<link rel="stylesheet" href="../../public/assets/css/style.css">
</head>

<body>

<div class="admin-wrapper">
<?php include "../sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>Edit Banner</h2>
        <p>Update homepage slider banner</p>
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
        <input type="text" name="title" value="<?php echo htmlspecialchars($banner['title']); ?>" required>
    </div>

    <div class="form-group">
        <label>Subtitle</label>
        <input type="text" name="subtitle" value="<?php echo htmlspecialchars($banner['subtitle']); ?>">
    </div>

    <div class="form-group">
        <label>Button Text</label>
        <input type="text" name="button_text" value="<?php echo htmlspecialchars($banner['button_text']); ?>">
    </div>

    <div class="form-group">
        <label>Button Link</label>
        <input type="text" name="button_link" value="<?php echo htmlspecialchars($banner['button_link']); ?>">
    </div>

    <div class="form-group">
        <label>Status</label>
        <select name="status">
            <option value="active" <?php if($banner['status']=="active") echo "selected"; ?>>Active</option>
            <option value="inactive" <?php if($banner['status']=="inactive") echo "selected"; ?>>Inactive</option>
        </select>
    </div>

</div>

<div class="form-group">
    <label>Change Banner Image</label>
    <input type="file" name="image" id="bannerImage" accept="image/*">

    <div class="image-preview-box banner-preview">
        <img id="bannerPreview" src="../../uploads/banners/<?php echo htmlspecialchars($current_image); ?>">
    </div>

    <small>
        Current: <?php echo htmlspecialchars($current_image); ?> |
        Recommended: 1600 × 600 px
    </small>
</div>

<button name="update" class="btn-primary">Update Banner</button>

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