<?php
include "../../includes/auth_check.php";
include "../../config/db.php";

if(isset($_GET['id']) && isset($_GET['event_id'])){
    $id = (int) $_GET['id'];
    $event_id = (int) $_GET['event_id'];

    mysqli_query($conn, "DELETE FROM event_images WHERE id='$id'");
    header("Location: gallery.php?id=$event_id");
    exit();
}

header("Location: index.php");
exit();
?>