<?php
$host = "localhost";    
$user = "root";         
$pass = "";             
$db   = "prototype_db";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database connection error: " . mysqli_connect_error());
}
