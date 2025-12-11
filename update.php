<?php
include 'config.php';

$id = $_POST['id'];
$fullname = $_POST['fullname'];
$email = $_POST['email'];
$course = $_POST['course'];

$sql = "UPDATE students SET fullname='$fullname', email='$email', course='$course' WHERE id=$id";
$conn->query($sql);

header("Location: index.php");
?>