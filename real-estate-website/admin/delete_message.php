<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include "../db.php";

$id = intval($_GET['id']);

mysqli_query($conn, "DELETE FROM contact_messages WHERE id = $id");

header("Location: messages.php");
exit();
