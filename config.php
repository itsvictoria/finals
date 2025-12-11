<?php
$servername = "localhost";
$username = "test1";
$password = "test1";
$dbname = "test1";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>