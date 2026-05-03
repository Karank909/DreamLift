<?php
include "../../includes/auth_check.php";
include "../../config/db.php";

if(isset($_GET['id'])){
    $id = (int) $_GET['id'];
    mysqli_query($conn, "DELETE FROM toppers WHERE id='$id'");
}

header("Location: index.php");
exit();
?>