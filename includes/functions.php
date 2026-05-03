<?php

function cleanInput($data)
{
    global $conn;
    return mysqli_real_escape_string($conn, trim($data));
}

function redirect($url)
{
    header("Location: $url");
    exit();
}

function showStatusBadge($status)
{
    if ($status == "active") {
        return "<span class='badge badge-success'>Active</span>";
    } elseif ($status == "inactive") {
        return "<span class='badge badge-danger'>Inactive</span>";
    } else {
        return "<span class='badge badge-warning'>$status</span>";
    }
}

function showFeeStatus($status)
{
    if ($status == "paid") {
        return "<span class='fee-paid'>✅ Paid</span>";
    } else {
        return "<span class='fee-pending'>Pending</span>";
    }
}

function generateReceiptNo()
{
    return "DLA-" . date("Ymd") . "-" . rand(1000, 9999);
}

function uploadImage($file, $folder)
{
    if (!isset($file) || $file['error'] != 0) {
        return "";
    }

    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        return "";
    }

    $newName = time() . "_" . rand(1000, 9999) . "." . $ext;
    $path = "../../uploads/" . $folder . "/" . $newName;

    if (move_uploaded_file($file['tmp_name'], $path)) {
        return $newName;
    }

    return "";
}

function uploadPDF($file, $folder)
{
    if (!isset($file) || $file['error'] != 0) {
        return "";
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if ($ext != "pdf") {
        return "";
    }

    $newName = time() . "_" . rand(1000, 9999) . ".pdf";
    $path = "../../uploads/" . $folder . "/" . $newName;

    if (move_uploaded_file($file['tmp_name'], $path)) {
        return $newName;
    }

    return "";
}
?>