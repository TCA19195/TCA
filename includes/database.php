<?php
// Database configuration
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'travel_booking';

$conn = mysqli_connect($host, $username, $password, $database);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>