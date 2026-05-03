<?php
include "../../includes/auth_check.php";
include "../../config/db.php";

$messages = mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact Messages</title>
    <link rel="stylesheet" href="../../public/assets/css/style.css">
</head>
<body>

<div class="admin-wrapper">

<?php include "../sidebar.php"; ?>

<main class="admin-main">

<div class="topbar">
    <div>
        <h2>Contact Messages</h2>
        <p>View enquiries received from public website</p>
    </div>
</div>

<div class="section-card">

    <div class="table-tools">
        <input type="text" id="searchInput" placeholder="Search name, phone, email, subject...">

        <select id="statusFilter">
            <option value="">All Messages</option>
            <option value="unread">Unread</option>
            <option value="read">Read</option>
        </select>
    </div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Subject</th>
                <th>Status</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
        <?php if(mysqli_num_rows($messages) > 0){ ?>
            <?php while($row = mysqli_fetch_assoc($messages)){ ?>
                <tr data-status="<?php echo $row['status']; ?>">
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['phone']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['subject']; ?></td>
                    <td>
                        <?php if($row['status'] == 'unread'){ ?>
                            <span class="fee-pending">Unread</span>
                        <?php } else { ?>
                            <span class="fee-paid">Read</span>
                        <?php } ?>
                    </td>
                    <td><?php echo date("d M Y", strtotime($row['created_at'])); ?></td>
                    <td>
                        <a class="btn-small blue" href="view.php?id=<?php echo $row['id']; ?>">View</a>
                        <a class="btn-small red" onclick="return confirm('Delete message?')" href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="7" class="empty-text">No messages found</td>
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

function filterMessages() {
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

searchInput.addEventListener("keyup", filterMessages);
statusFilter.addEventListener("change", filterMessages);
</script>

</body>
</html>