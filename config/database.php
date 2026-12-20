<?php
$host = "localhost";
$user = "root";
$password = "";
$db = "cpprojectdb";
$port = 3306;

mysqli_report(MYSQLI_REPORT_OFF);
$dbcon = mysqli_connect($host, $user, $password, $db, $port);
if (!$dbcon) {
    die("Database connection failed: " . mysqli_connect_error());
}
mysqli_set_charset($dbcon, 'utf8mb4');
