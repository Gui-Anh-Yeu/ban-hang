<?php
$connect = mysqli_connect("localhost","root","","phone_store");
if (!$connect) die("Kết nối thất bại: " . mysqli_connect_error());
$connect->set_charset("utf8mb4");
