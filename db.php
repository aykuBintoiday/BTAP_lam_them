<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "vku";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Kết nối CSDL thất bại: " . mysqli_connect_error());
}
?>
