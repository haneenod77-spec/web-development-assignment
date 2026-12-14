<?php
$conn = mysqli_connect("localhost", "root", "", "web_assignment");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
?>