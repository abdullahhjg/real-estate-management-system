<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include "../db.php";

$id = intval($_GET['id']);

mysqli_query($conn, "UPDATE contact_messages SET status='read' WHERE id=$id");

header("Location: messages.php");
exit();
