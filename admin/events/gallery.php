<?php
include "../../includes/auth_check.php";
include "../../config/db.php";
include "../../includes/functions.php";

if(!isset($_GET['id']) || empty($_GET['id'])){
    header("Location: index.php");
    exit();
}

$event_id = (int) $_GET['id'];

$event = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM events WHERE id='$event_id'"));

if(!$event){
    header("Location: index.php");
    exit();
}

$error = "";
$success = "";

if(isset($_POST['upload'])){

    $caption = cleanInput($_POST['caption']);

    if(!empty($_FILES['images']['name'][0])){

        $total_files = count($_FILES['images']['name']);
        $uploaded_count = 0;

        for($i = 0; $i < $total_files; $i++){

            $file = [
                'name' => $_FILES['images']['name'][$i],
                'type' => $_FILES['images']['type'][$i],
                'tmp_name' => $_FILES['images']['tmp_name'][$i],
                'error' => $_FILES['images']['error'][$i],
                'size' => $_FILES['images']['size'][$i]
            ];

            $image = uploadImage($file, "events");

            if($image != ""){
                mysqli_query($conn, "
                    INSERT INTO event_images (event_id, image, caption)
                    VALUES ('$event_id', '$image', '$caption')
                ");
                $uploaded_count++;
            }
        }

        if($uploaded_count > 0){
            $success = "$uploaded_count image(s) uploaded successfully.";
        } else {
            $error = "No valid image uploaded.";
        }

    } else {
        $error = "Please select at least one image.";
    }
}

$gallery = mysqli_query($conn, "
    SELECT * FROM event_images 
    WHERE event_id='$event_id'
    ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Event Gallery</title>
    <link rel="stylesheet" href="../../public/assets/css/style.css">
</head>
<body>

<div class="admin-wrapper">

<?php include "../sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>Manage Gallery</h2>
        <p><?php echo htmlspecialchars($event['title']); ?></p>
    </div>
    <a href="index.php" class="btn-orange">← Back</a>
</div>

<div class="section-card">

    <?php if($error != ""){ ?>
        <div class="alert-error"><?php echo $error; ?></div>
    <?php } ?>

    <?php if($success != ""){ ?>
        <div class="alert-success"><?php echo $success; ?></div>
    <?php } ?>

    <form method="POST" enctype="multipart/form-data" class="admin-form">

        <div class="form-grid">
            <div class="form-group">
                <label>Select Event Images</label>
                <input type="file" name="images[]" id="galleryImages" accept="image/*" multiple required>
                <small>You can select multiple images together.</small>
            </div>

            <div class="form-group">
                <label>Caption</label>
                <input type="text" name="caption" placeholder="Example: Annual Function Photos">
            </div>
        </div>

        <div class="multi-preview-grid" id="multiPreview"></div>

        <button name="upload" class="btn-primary">Upload Images</button>

    </form>

</div>

<div class="section-card" style="margin-top:25px;">
    <div class="section-header">
        <h3>Uploaded Images</h3>
        <span class="fee-paid"><?php echo mysqli_num_rows($gallery); ?> Images</span>
    </div>

    <div class="admin-gallery-grid">

        <?php if(mysqli_num_rows($gallery) > 0){ ?>
            <?php while($img = mysqli_fetch_assoc($gallery)){ ?>
                <div class="admin-gallery-card">
                    <img src="../../uploads/events/<?php echo htmlspecialchars($img['image']); ?>">

                    <div class="admin-gallery-body">
                        <p><?php echo $img['caption'] ? htmlspecialchars($img['caption']) : "No caption"; ?></p>

                        <a class="btn-small red"
                           onclick="return confirm('Delete this image?')"
                           href="delete-gallery-image.php?id=<?php echo $img['id']; ?>&event_id=<?php echo $event_id; ?>">
                           Delete
                        </a>
                    </div>
                </div>
            <?php } ?>
        <?php } else { ?>
            <div class="empty-text">No gallery images uploaded yet.</div>
        <?php } ?>

    </div>
</div>

</main>
</div>

<script>
const galleryInput = document.getElementById("galleryImages");
const multiPreview = document.getElementById("multiPreview");

galleryInput.addEventListener("change", function () {
    multiPreview.innerHTML = "";

    Array.from(this.files).forEach(file => {
        if (!file.type.startsWith("image/")) return;

        const imgBox = document.createElement("div");
        imgBox.className = "multi-preview-card";

        const img = document.createElement("img");
        img.src = URL.createObjectURL(file);

        imgBox.appendChild(img);
        multiPreview.appendChild(imgBox);
    });
});
</script>

</body>
</html>