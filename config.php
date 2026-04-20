<?php
$host = "localhost";
$user = "root";
$pass = "admin123";
$dbname = "management_db"; // Ilisdi ni sa ngalan sa imong database

$con = mysqli_connect($host, $user, $pass, $dbname);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}
?>