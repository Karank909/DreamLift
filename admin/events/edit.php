<?php
include "../../includes/auth_check.php";
include "../../config/db.php";
include "../../includes/functions.php";

if(!isset($_GET['id']) || empty($_GET['id'])){
    header("Location: index.php");
    exit();
}

$id = (int) $_GET['id'];

$event = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM events WHERE id='$id'"));

if(!$event){
    header("Location: index.php");
    exit();
}

$error = "";

if(isset($_POST['update'])){
    $title = cleanInput($_POST['title']);
    $event_date = cleanInput($_POST['event_date']);
    $description = cleanInput($_POST['description']);
    $status = cleanInput($_POST['status']);

    if(!empty($_FILES['cover_image']['name'])){
        $cover_image = uploadImage($_FILES['cover_image'], "events");

        if($cover_image != ""){
            mysqli_query($conn, "UPDATE events SET cover_image='$cover_image' WHERE id='$id'");
        }
    }

    $update = mysqli_query($conn, "
        UPDATE events SET
        title='$title',
        event_date='$event_date',
        description='$description',
        status='$status'
        WHERE id='$id'
    ");

    if($update){
        header("Location: index.php");
        exit();
    } else {
        $error = "Failed to update event: " . mysqli_error($conn);
    }
}

$current_image = $event['cover_image'] ? $event['cover_image'] : 'default-event.jpg';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Event</title>
    <link rel="stylesheet" href="../../public/assets/css/style.css">
</head>
<body>

<div class="admin-wrapper">
<?php include "../sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>Edit Event</h2>
        <p>Update event cover image and details</p>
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
            <input type="text" name="title" value="<?php echo htmlspecialchars($event['title']); ?>" required>
        </div>

        <div class="form-group">
            <label>Event Date</label>
            <input type="date" name="event_date" value="<?php echo htmlspecialchars($event['event_date']); ?>">
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status">
                <option value="active" <?php if($event['status'] == 'active') echo "selected"; ?>>Active</option>
                <option value="inactive" <?php if($event['status'] == 'inactive') echo "selected"; ?>>Inactive</option>
            </select>
        </div>
    </div>

    <div class="form-group">
        <label>Change Cover Image</label>
        <input type="file" name="cover_image" id="eventImage" accept="image/*">

        <div class="image-preview-box banner-preview">
            <img id="eventPreview" src="../../uploads/events/<?php echo htmlspecialchars($current_image); ?>">
        </div>

        <small>
            Current: <?php echo htmlspecialchars($current_image); ?> |
            Recommended: 1200 × 600 px
        </small>
    </div>

    <div class="form-group">
        <label>Description</label>
        <textarea name="description" rows="5"><?php echo htmlspecialchars($event['description']); ?></textarea>
    </div>

    <button name="update" class="btn-primary">Update Event</button>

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