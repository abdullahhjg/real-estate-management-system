<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include "../db.php";

if (!isset($_GET['img_id']) || !isset($_GET['property_id'])) {
    die("Invalid request");
}

$img_id = (int)$_GET['img_id'];
$property_id = (int)$_GET['property_id'];

// ✅ Get file name
$res = mysqli_query($conn, "SELECT filename FROM property_images WHERE id=$img_id");
$row = mysqli_fetch_assoc($res);

if ($row) {
    $filePath = "../images/" . $row['filename'];

    // delete from DB
    mysqli_query($conn, "DELETE FROM property_images WHERE id=$img_id");

    // delete file from folder
    if (file_exists($filePath)) {
        unlink($filePath);
    }
}

// back to edit page
header("Location: edit_property.php?id=$property_id");
exit();
?>
