<?php
include "../../includes/auth_check.php";
include "../../config/db.php";
include "../../includes/functions.php";

$materials = mysqli_query($conn, "
    SELECT notes.*, courses.course_name 
    FROM notes 
    LEFT JOIN courses ON notes.course_id = courses.id
    ORDER BY notes.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Study Material Management</title>
    <link rel="stylesheet" href="../../public/assets/css/style.css">
</head>
<body>

<div class="admin-wrapper">
<?php include "../sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>Study Material</h2>
        <p>Manage notes, test questions and previous year papers</p>
    </div>
    <a href="add.php" class="btn-orange">+ Add Material</a>
</div>

<div class="section-card">

    <div class="table-tools">
        <input type="text" id="searchInput" placeholder="Search title, course, type...">

        <select id="typeFilter">
            <option value="">All Types</option>
            <option value="notes">Notes</option>
            <option value="test_questions">Test Questions</option>
            <option value="previous_year">Previous Year Papers</option>
        </select>

        <select id="statusFilter">
            <option value="">All Status</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </select>
    </div>

    <div class="material-card-grid" id="materialGrid">

        <?php if(mysqli_num_rows($materials) > 0){ ?>
            <?php while($row = mysqli_fetch_assoc($materials)){ ?>

                <?php
                $typeLabel = "Notes";
                if($row['material_type'] == "test_questions"){
                    $typeLabel = "Test Questions";
                } elseif($row['material_type'] == "previous_year"){
                    $typeLabel = "Previous Year Paper";
                }

                $thumbnail = $row['thumbnail'] ? $row['thumbnail'] : 'default-notes.jpg';
                ?>

                <div class="material-card"
                     data-type="<?php echo $row['material_type']; ?>"
                     data-status="<?php echo $row['status']; ?>">

                    <div class="material-img">
                        <img src="../../uploads/notes_thumbnails/<?php echo htmlspecialchars($thumbnail); ?>">
                        <span><?php echo $typeLabel; ?></span>
                    </div>

                    <div class="material-body">
                        <h3><?php echo htmlspecialchars($row['title']); ?></h3>

                        <p class="material-course">
                            <?php echo $row['course_name'] ? htmlspecialchars($row['course_name']) : "No Course"; ?>
                        </p>

                        <p class="material-desc">
                            <?php echo htmlspecialchars(substr($row['description'], 0, 90)); ?>...
                        </p>

                        <div class="material-actions">
                            <a class="btn-small blue" target="_blank" href="../../uploads/notes/<?php echo htmlspecialchars($row['file_name']); ?>">
                                View PDF
                            </a>

                            <a class="btn-small orange" href="edit.php?id=<?php echo $row['id']; ?>">
                                Edit
                            </a>

                            <a class="btn-small red" onclick="return confirm('Delete material?')" href="delete.php?id=<?php echo $row['id']; ?>">
                                Delete
                            </a>
                        </div>
                    </div>

                </div>

            <?php } ?>
        <?php } else { ?>
            <div class="empty-text">No study material found</div>
        <?php } ?>

    </div>

</div>

</main>
</div>

<script>
const searchInput = document.getElementById("searchInput");
const typeFilter = document.getElementById("typeFilter");
const statusFilter = document.getElementById("statusFilter");
const cards = document.querySelectorAll(".material-card");

function filterMaterials() {
    let searchValue = searchInput.value.toLowerCase();
    let typeValue = typeFilter.value;
    let statusValue = statusFilter.value;

    cards.forEach(card => {
        let text = card.innerText.toLowerCase();
        let type = card.getAttribute("data-type");
        let status = card.getAttribute("data-status");

        let matchSearch = text.includes(searchValue);
        let matchType = typeValue === "" || type === typeValue;
        let matchStatus = statusValue === "" || status === statusValue;

        card.style.display = matchSearch && matchType && matchStatus ? "" : "none";
    });
}

searchInput.addEventListener("keyup", filterMaterials);
typeFilter.addEventListener("change", filterMaterials);
statusFilter.addEventListener("change", filterMaterials);
</script>

</body>
</html>