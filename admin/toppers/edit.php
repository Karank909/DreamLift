<?php
include "../../includes/auth_check.php";
include "../../config/db.php";
include "../../includes/functions.php";

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = (int) $_GET['id'];

$topper = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM toppers WHERE id='$id'"));

if (!$topper) {
    header("Location: index.php");
    exit();
}

$error = "";

if (isset($_POST['update'])) {

    $student_name = cleanInput($_POST['student_name']);
    $class_name = cleanInput($_POST['class_name']);
    $marks = cleanInput($_POST['marks']);
    $achievement = cleanInput($_POST['achievement']);
    $status = cleanInput($_POST['status']);

    if (!empty($_FILES['photo']['name'])) {
        $photo = uploadImage($_FILES['photo'], "toppers");

        if ($photo != "") {
            mysqli_query($conn, "UPDATE toppers SET photo='$photo' WHERE id='$id'");
        }
    }

    $update = mysqli_query($conn, "
        UPDATE toppers SET
        student_name='$student_name',
        class_name='$class_name',
        marks='$marks',
        achievement='$achievement',
        status='$status'
        WHERE id='$id'
    ");

    if ($update) {
        header("Location: index.php");
        exit();
    } else {
        $error = "Failed to update topper: " . mysqli_error($conn);
    }
}

$current_photo = $topper['photo'] ? $topper['photo'] : 'default-topper.jpg';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Topper</title>
    <link rel="stylesheet" href="../../public/assets/css/style.css">
</head>

<body>

<div class="admin-wrapper">
<?php include "../sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>Edit Topper</h2>
        <p>Update topper details</p>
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
        <label>Student Name</label>
        <input type="text" name="student_name" value="<?php echo htmlspecialchars($topper['student_name']); ?>" required>
    </div>

    <div class="form-group">
        <label>Class</label>
        <input type="text" name="class_name" value="<?php echo htmlspecialchars($topper['class_name']); ?>">
    </div>

    <div class="form-group">
        <label>Marks / Percentage</label>
        <input type="text" name="marks" value="<?php echo htmlspecialchars($topper['marks']); ?>">
    </div>

    <div class="form-group">
        <label>Achievement</label>
        <input type="text" name="achievement" value="<?php echo htmlspecialchars($topper['achievement']); ?>">
    </div>

    <div class="form-group">
        <label>Status</label>
        <select name="status">
            <option value="active" <?php if ($topper['status'] == 'active') echo "selected"; ?>>Active</option>
            <option value="inactive" <?php if ($topper['status'] == 'inactive') echo "selected"; ?>>Inactive</option>
        </select>
    </div>

</div>

<div class="form-group">
    <label>Change Photo</label>
    <input type="file" name="photo" id="topperPhoto" accept="image/*">

    <div class="image-preview-box portrait-preview">
        <img id="topperPreview" src="../../uploads/toppers/<?php echo htmlspecialchars($current_photo); ?>">
    </div>

    <small>
        Current: <?php echo htmlspecialchars($current_photo); ?> |
        Recommended: portrait image
    </small>
</div>

<button name="update" class="btn-primary">Update Topper</button>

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