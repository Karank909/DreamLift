<?php
include "../../includes/auth_check.php";
include "../../config/db.php";

if(!isset($_GET['id'])){
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

mysqli_query($conn, "UPDATE contact_messages SET status='read' WHERE id='$id'");

$message = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM contact_messages WHERE id='$id'"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Message</title>
    <link rel="stylesheet" href="../../public/assets/css/style.css">
</head>
<body>

<div class="admin-wrapper">
<?php include "../sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>Message Details</h2>
        <p>Complete enquiry information</p>
    </div>
    <a href="index.php" class="btn-orange">← Back</a>
</div>

<div class="section-card message-detail-card">
    <h3><?php echo $message['subject']; ?></h3>

    <div class="profile-grid">
        <div><strong>Name:</strong> <?php echo $message['name']; ?></div>
        <div><strong>Phone:</strong> <?php echo $message['phone']; ?></div>
        <div><strong>Email:</strong> <?php echo $message['email']; ?></div>
        <div><strong>Date:</strong> <?php echo date("d M Y h:i A", strtotime($message['created_at'])); ?></div>
    </div>

    <div class="message-box">
        <?php echo nl2br($message['message']); ?>
    </div>
</div>

</main>
</div>

</body>
</html>