<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: index.php");
    exit();
}

$id = $_SESSION['student_id'];

$student = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM students WHERE id='$id'"));
$course_id = $student['course_id'];

$materials = mysqli_query($conn, "
    SELECT * FROM notes 
    WHERE course_id='$course_id' AND status='active'
    ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Study Material</title>
    <link rel="stylesheet" href="../public/assets/css/style.css">
</head>
<body>

<div class="admin-wrapper">
<?php include "sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>Study Material</h2>
        <p>Download your course notes, test questions and previous year papers</p>
    </div>
</div>

<div class="section-card">

    <div class="table-tools">
        <input type="text" id="searchInput" placeholder="Search material...">

        <select id="typeFilter">
            <option value="">All Materials</option>
            <option value="notes">Notes</option>
            <option value="test_questions">Test Questions</option>
            <option value="previous_year">Previous Year Papers</option>
        </select>
    </div>

    <div class="material-card-grid">

        <?php if (mysqli_num_rows($materials) > 0) { ?>
            <?php while ($row = mysqli_fetch_assoc($materials)) { ?>

                <?php
                $typeLabel = "Notes";
                if($row['material_type'] == "test_questions"){
                    $typeLabel = "Test Questions";
                } elseif($row['material_type'] == "previous_year"){
                    $typeLabel = "Previous Year Paper";
                }

                $thumbnail = $row['thumbnail'] ? $row['thumbnail'] : 'default-notes.jpg';
                ?>

                <div class="material-card" data-type="<?php echo $row['material_type']; ?>">

                    <div class="material-img">
                        <img src="../uploads/notes_thumbnails/<?php echo htmlspecialchars($thumbnail); ?>">
                        <span><?php echo $typeLabel; ?></span>
                    </div>

                    <div class="material-body">
                        <h3><?php echo htmlspecialchars($row['title']); ?></h3>

                        <p class="material-desc">
                            <?php echo htmlspecialchars(substr($row['description'], 0, 100)); ?>...
                        </p>

                        <a target="_blank" href="../uploads/notes/<?php echo htmlspecialchars($row['file_name']); ?>" class="btn-primary">
                            Download PDF
                        </a>
                    </div>

                </div>

            <?php } ?>
        <?php } else { ?>
            <div class="empty-text">No study material available for your course.</div>
        <?php } ?>

    </div>

</div>

</main>
</div>

<script>
const searchInput = document.getElementById("searchInput");
const typeFilter = document.getElementById("typeFilter");
const cards = document.querySelectorAll(".material-card");

function filterMaterials() {
    let searchValue = searchInput.value.toLowerCase();
    let typeValue = typeFilter.value;

    cards.forEach(card => {
        let text = card.innerText.toLowerCase();
        let type = card.getAttribute("data-type");

        let matchSearch = text.includes(searchValue);
        let matchType = typeValue === "" || type === typeValue;

        card.style.display = matchSearch && matchType ? "" : "none";
    });
}

searchInput.addEventListener("keyup", filterMaterials);
typeFilter.addEventListener("change", filterMaterials);
</script>

</body>
</html>