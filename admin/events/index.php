<?php
include "../../includes/auth_check.php";
include "../../config/db.php";
include "../../includes/functions.php";

$events = mysqli_query($conn, "SELECT * FROM events ORDER BY event_date DESC, id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Event Management</title>
    <link rel="stylesheet" href="../../public/assets/css/style.css">
</head>
<body>

<div class="admin-wrapper">

<?php include "../sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>Event Management</h2>
        <p>Manage events, cover images and event galleries</p>
    </div>
    <a href="add.php" class="btn-orange">+ Add Event</a>
</div>

<div class="section-card">

    <div class="table-tools">
        <input type="text" id="searchInput" placeholder="Search event title, date...">

        <select id="statusFilter">
            <option value="">All Status</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </select>
    </div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>Cover</th>
                <th>Title</th>
                <th>Date</th>
                <th>Status</th>
                <th>Gallery</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
        <?php if(mysqli_num_rows($events) > 0){ ?>
            <?php while($row = mysqli_fetch_assoc($events)){ ?>

                <?php
                $event_id = $row['id'];
                $gallery_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM event_images WHERE event_id='$event_id'"))['total'];
                ?>

                <tr data-status="<?php echo $row['status']; ?>">
                    <td>
                        <img class="table-img" src="../../uploads/events/<?php echo $row['cover_image'] ? $row['cover_image'] : 'default-event.jpg'; ?>">
                    </td>

                    <td><?php echo $row['title']; ?></td>

                    <td>
                        <?php echo $row['event_date'] ? date("d M Y", strtotime($row['event_date'])) : "No Date"; ?>
                    </td>

                    <td><?php echo showStatusBadge($row['status']); ?></td>

                    <td>
                        <a class="btn-small blue" href="gallery.php?id=<?php echo $row['id']; ?>">
                            Manage Gallery (<?php echo $gallery_count; ?>)
                        </a>
                    </td>

                    <td>
                        <a class="btn-small orange" href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
                        <a class="btn-small red" onclick="return confirm('Delete event?')" href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="6" class="empty-text">No events found</td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

</div>

</main>
</div>

<script>
const searchInput = document.getElementById("searchInput");
const statusFilter = document.getElementById("statusFilter");
const rows = document.querySelectorAll("tbody tr");

function filterTable() {
    let searchValue = searchInput.value.toLowerCase();
    let statusValue = statusFilter.value.toLowerCase();

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        let status = row.getAttribute("data-status");

        let matchSearch = text.includes(searchValue);
        let matchStatus = statusValue === "" || status === statusValue;

        row.style.display = matchSearch && matchStatus ? "" : "none";
    });
}

searchInput.addEventListener("keyup", filterTable);
statusFilter.addEventListener("change", filterTable);
</script>

</body>
</html>