<?php
include "../../includes/auth_check.php";
include "../../config/db.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    mysqli_query($conn, "DELETE FROM students WHERE id='$id'");
}

header("Location: index.php");
exit();
?>