<?php
include 'config.php';

$fullname = $_POST['fullname'];
$email = $_POST['email'];
$course = $_POST['course'];

$sql = "INSERT INTO students (fullname, email, course) VALUES ('$fullname', '$email', '$course')";
$conn->query($sql);

header("Location: index.php");
?>