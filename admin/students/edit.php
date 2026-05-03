<?php
include "../../includes/auth_check.php";
include "../../config/db.php";
include "../../includes/functions.php";

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = (int) $_GET['id'];

$student = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM students WHERE id='$id'"));
$courses = mysqli_query($conn, "SELECT * FROM courses WHERE status='active' ORDER BY course_name ASC");

if (!$student) {
    header("Location: index.php");
    exit();
}

$error = "";

if (isset($_POST['update'])) {

    $name = cleanInput($_POST['student_name']);
    $phone = cleanInput($_POST['phone']);
    $parent_phone = cleanInput($_POST['parent_phone']);
    $email = cleanInput($_POST['email']);
    $address = cleanInput($_POST['address']);
    $course_id = cleanInput($_POST['course_id']);
    $batch_name = cleanInput($_POST['batch_name']);
    $total_fee = cleanInput($_POST['total_fee']);
    $paid_fee = cleanInput($_POST['paid_fee']);
    $admission_date = cleanInput($_POST['admission_date']);
    $password = cleanInput($_POST['password']);

    $remaining = $total_fee - $paid_fee;

    if ($remaining <= 0) {
        $remaining = 0;
        $status = "paid";
    } else {
        $status = "pending";
    }

    if (!empty($_FILES['photo']['name'])) {
        $photo = uploadImage($_FILES['photo'], "students");

        if ($photo != "") {
            mysqli_query($conn, "UPDATE students SET photo='$photo' WHERE id='$id'");
        }
    }

    $update = mysqli_query($conn, "
        UPDATE students SET
        student_name='$name',
        phone='$phone',
        parent_phone='$parent_phone',
        email='$email',
        address='$address',
        course_id='$course_id',
        batch_name='$batch_name',
        total_fee='$total_fee',
        paid_fee='$paid_fee',
        remaining_fee='$remaining',
        admission_date='$admission_date',
        fee_status='$status',
        password='$password'
        WHERE id='$id'
    ");

    if ($update) {
        header("Location: view.php?id=$id");
        exit();
    } else {
        $error = "Failed to update student: " . mysqli_error($conn);
    }
}

$current_photo = $student['photo'] ? $student['photo'] : 'default-student.png';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="../../public/assets/css/style.css">
</head>
<body>

<div class="admin-wrapper">

<?php include "../sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>Edit Student</h2>
        <p>Update student details, photo, fees and login password</p>
    </div>
    <a href="index.php" class="btn-orange">← Back</a>
</div>

<div class="section-card">

<?php if ($error != "") { ?>
    <div class="alert-error"><?php echo $error; ?></div>
<?php } ?>

<form method="POST" enctype="multipart/form-data" class="admin-form">

    <h3>Student Details</h3>
    <br>

    <div class="form-grid">

        <div class="form-group">
            <label>Student Name</label>
            <input type="text" name="student_name" value="<?php echo htmlspecialchars($student['student_name']); ?>" required>
        </div>

        <div class="form-group">
            <label>Student Phone</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($student['phone']); ?>" required>
        </div>

        <div class="form-group">
            <label>Parent Phone</label>
            <input type="text" name="parent_phone" value="<?php echo htmlspecialchars($student['parent_phone']); ?>">
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($student['email']); ?>">
        </div>

    </div>

    <div class="form-group">
        <label>Change Student Photo</label>
        <input type="file" name="photo" id="studentPhoto" accept="image/*">

        <div class="image-preview-box portrait-preview">
            <img id="studentPreview" src="../../uploads/students/<?php echo htmlspecialchars($current_photo); ?>">
        </div>

        <small>
            Current: <?php echo htmlspecialchars($current_photo); ?> |
            Recommended: portrait image. Face should be in upper center.
        </small>
    </div>

    <h3>Course & Fee Details</h3>
    <br>

    <div class="form-grid">

        <div class="form-group">
            <label>Course</label>
            <select name="course_id" id="courseSelect" required>
                <option value="">Select Course</option>
                <?php while($c = mysqli_fetch_assoc($courses)) { ?>
                    <option 
                        value="<?php echo $c['id']; ?>" 
                        data-fee="<?php echo $c['fees']; ?>"
                        <?php if($student['course_id'] == $c['id']) echo "selected"; ?>>
                        <?php echo $c['course_name']; ?> - ₹<?php echo number_format($c['fees']); ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="form-group">
            <label>Batch Name</label>
            <input type="text" name="batch_name" value="<?php echo htmlspecialchars($student['batch_name']); ?>">
        </div>

        <div class="form-group">
            <label>Total Fee</label>
            <input type="number" name="total_fee" id="total_fee" value="<?php echo htmlspecialchars($student['total_fee']); ?>" required>
        </div>

        <div class="form-group">
            <label>Paid Fee</label>
            <input type="number" name="paid_fee" id="paid_fee" value="<?php echo htmlspecialchars($student['paid_fee']); ?>" required>
        </div>

        <div class="form-group">
            <label>Remaining Fee</label>
            <input type="number" id="remaining_fee" value="<?php echo htmlspecialchars($student['remaining_fee']); ?>" readonly>
        </div>

        <div class="form-group">
            <label>Admission Date</label>
            <input type="date" name="admission_date" value="<?php echo htmlspecialchars($student['admission_date']); ?>" required>
        </div>

    </div>

    <h3>Login Details</h3>
    <br>

    <div class="form-grid">
        <div class="form-group">
            <label>Student Login Password</label>
            <input type="text" name="password" value="<?php echo htmlspecialchars($student['password']); ?>" required>
        </div>
    </div>

    <div class="form-group">
        <label>Address</label>
        <textarea name="address" rows="4"><?php echo htmlspecialchars($student['address']); ?></textarea>
    </div>

    <button name="update" class="btn-primary">Update Student</button>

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

previewImage("studentPhoto", "studentPreview");

const totalFee = document.getElementById("total_fee");
const paidFee = document.getElementById("paid_fee");
const remainingFee = document.getElementById("remaining_fee");

function calculateRemaining() {
    let total = parseFloat(totalFee.value) || 0;
    let paid = parseFloat(paidFee.value) || 0;
    let remaining = total - paid;

    if (remaining < 0) remaining = 0;
    remainingFee.value = remaining;
}

totalFee.addEventListener("input", calculateRemaining);
paidFee.addEventListener("input", calculateRemaining);
calculateRemaining();
</script>

</body>
</html>