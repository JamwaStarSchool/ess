<?php

$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'yian';
$port = 3306;

$conn = mysqli_connect($host, $username, $password, $dbname, $port);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

?>