<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "im102_week1";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>