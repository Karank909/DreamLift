<?php
include "../../includes/auth_check.php";
include "../../config/db.php";
include "../../includes/functions.php";

$courses = mysqli_query($conn, "SELECT * FROM courses WHERE status='active' ORDER BY course_name ASC");

$error = "";

if (isset($_POST['save'])) {
    $student_name = cleanInput($_POST['student_name']);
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

    $remaining_fee = $total_fee - $paid_fee;

    if ($remaining_fee <= 0) {
        $remaining_fee = 0;
        $fee_status = "paid";
    } else {
        $fee_status = "pending";
    }

    $photo = uploadImage($_FILES['photo'], "students");

    $query = "INSERT INTO students 
    (student_name, phone, parent_phone, email, address, course_id, batch_name, total_fee, paid_fee, remaining_fee, admission_date, photo, fee_status, password)
    VALUES 
    ('$student_name', '$phone', '$parent_phone', '$email', '$address', '$course_id', '$batch_name', '$total_fee', '$paid_fee', '$remaining_fee', '$admission_date', '$photo', '$fee_status', '$password')";

    if (mysqli_query($conn, $query)) {
        $student_id = mysqli_insert_id($conn);

        if ($paid_fee > 0) {
            $receipt_no = generateReceiptNo();
            $payment_date = $admission_date;

            mysqli_query($conn, "INSERT INTO fee_payments 
            (student_id, receipt_no, payment_amount, payment_mode, payment_date, description)
            VALUES 
            ('$student_id', '$receipt_no', '$paid_fee', 'Cash', '$payment_date', 'Admission Fee Payment')");
        }

        header("Location: index.php");
        exit();
    } else {
        $error = "Failed to add student: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student - DreamLift Academy</title>
    <link rel="stylesheet" href="../../public/assets/css/style.css">
</head>
<body>

<div class="admin-wrapper">

<?php include "../sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>Add Student</h2>
        <p>Add student profile, photo, course and fees</p>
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
            <input type="text" name="student_name" required>
        </div>

        <div class="form-group">
            <label>Student Phone</label>
            <input type="text" name="phone" required>
        </div>

        <div class="form-group">
            <label>Parent Phone</label>
            <input type="text" name="parent_phone">
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email">
        </div>
    </div>

    <div class="form-group">
        <label>Student Photo</label>
        <input type="file" name="photo" id="studentPhoto" accept="image/*">

        <div class="image-preview-box portrait-preview">
            <img id="studentPreview" src="../../uploads/students/default-student.png">
        </div>

        <small>Recommended: portrait image. Face should be in upper center.</small>
    </div>

    <h3>Course & Fee Details</h3>
    <br>

    <div class="form-grid">
        <div class="form-group">
            <label>Course</label>
            <select name="course_id" id="courseSelect" required>
                <option value="">Select Course</option>
                <?php while ($course = mysqli_fetch_assoc($courses)) { ?>
                    <option value="<?php echo $course['id']; ?>" data-fee="<?php echo $course['fees']; ?>">
                        <?php echo $course['course_name']; ?> - ₹<?php echo number_format($course['fees']); ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="form-group">
            <label>Batch Name</label>
            <input type="text" name="batch_name" placeholder="Morning Batch A">
        </div>

        <div class="form-group">
            <label>Total Fee</label>
            <input type="number" name="total_fee" id="total_fee" required>
        </div>

        <div class="form-group">
            <label>Paid Fee</label>
            <input type="number" name="paid_fee" id="paid_fee" value="0" required>
        </div>

        <div class="form-group">
            <label>Remaining Fee</label>
            <input type="number" id="remaining_fee" readonly>
        </div>

        <div class="form-group">
            <label>Admission Date</label>
            <input type="date" name="admission_date" value="<?php echo date('Y-m-d'); ?>" required>
        </div>
    </div>

    <h3>Login Details</h3>
    <br>

    <div class="form-grid">
        <div class="form-group">
            <label>Student Login Password</label>
            <input type="text" name="password" value="12345" required>
        </div>
    </div>

    <div class="form-group">
        <label>Address</label>
        <textarea name="address" rows="4"></textarea>
    </div>

    <button type="submit" name="save" class="btn-primary">Save Student</button>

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

const courseSelect = document.getElementById("courseSelect");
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

courseSelect.addEventListener("change", function() {
    let selected = this.options[this.selectedIndex];
    let fee = selected.getAttribute("data-fee");

    if (fee) {
        totalFee.value = fee;
        calculateRemaining();
    }
});

totalFee.addEventListener("input", calculateRemaining);
paidFee.addEventListener("input", calculateRemaining);
calculateRemaining();
</script>

</body>
</html>