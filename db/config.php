<?php
$conn = mysqli_connect("localhost", "root", "", "agro");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
