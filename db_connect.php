<?php
$host = 'localhost';
$user = 'root';
$pass = ''; // Leave this blank if you haven't set a MySQL password in XAMPP
$db_name = 'first_sector_db';

$conn = new mysqli($host, $user, $pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>