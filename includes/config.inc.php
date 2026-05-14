<?php
$server_name = "localhost";
$user_name = "root";
$password = "";
$database_name = "rkrk_db";

$conn = mysqli_connect($server_name, $user_name, $password, $database_name);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

?>
<!-- 
CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `user_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) -->