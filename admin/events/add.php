<?php
include "../../includes/auth_check.php";
include "../../config/db.php";
include "../../includes/functions.php";

$error = "";

if(isset($_POST['save'])){
    $title = cleanInput($_POST['title']);
    $event_date = cleanInput($_POST['event_date']);
    $description = cleanInput($_POST['description']);
    $status = cleanInput($_POST['status']);

    $cover_image = uploadImage($_FILES['cover_image'], "events");

    $query = "INSERT INTO events (title, event_date, cover_image, description, status)
              VALUES ('$title', '$event_date', '$cover_image', '$description', '$status')";

    if(mysqli_query($conn, $query)){
        header("Location: index.php");
        exit();
    } else {
        $error = "Failed to add event: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Event</title>
    <link rel="stylesheet" href="../../public/assets/css/style.css">
</head>
<body>

<div class="admin-wrapper">
<?php include "../sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>Add Event</h2>
        <p>Add event cover and details</p>
    </div>
    <a href="index.php" class="btn-orange">← Back</a>
</div>

<div class="section-card">

<?php if($error != ""){ ?>
    <div class="alert-error"><?php echo $error; ?></div>
<?php } ?>

<form method="POST" enctype="multipart/form-data" class="admin-form">

    <div class="form-grid">
        <div class="form-group">
            <label>Event Title</label>
            <input type="text" name="title" required>
        </div>

        <div class="form-group">
            <label>Event Date</label>
            <input type="date" name="event_date">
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
        <label>Cover Image</label>
        <input type="file" name="cover_image" id="eventImage" accept="image/*">

        <div class="image-preview-box banner-preview">
            <img id="eventPreview" src="../../uploads/events/default-event.jpg">
        </div>

        <small>Recommended: 1200 × 600 px (center cropped)</small>
    </div>

    <div class="form-group">
        <label>Description</label>
        <textarea name="description" rows="5"></textarea>
    </div>

    <button name="save" class="btn-primary">Save Event</button>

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

previewImage("eventImage", "eventPreview");
</script>

</body>
</html>