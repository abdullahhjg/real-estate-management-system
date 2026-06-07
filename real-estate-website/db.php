<?php
$host = "localhost";
$user = "estate_user";
$password = "estate123";
$database = "real_estate_db";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
