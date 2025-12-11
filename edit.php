<?php
include 'config.php';
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM students WHERE id=$id");
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head><title>Edit Student</title></head>
<body>
<h2>Edit Student</h2>
<form action="update.php" method="POST">
<input type="hidden" name="id" value="<?= $row['id'] ?>">
Full Name: <input type="text" name="fullname" value="<?= $row['fullname'] ?>" required><br><br>
Email: <input type="email" name="email" value="<?= $row['email'] ?>" required><br><br>
Course: <input type="text" name="course" value="<?= $row['course'] ?>"><br><br>
<button type="submit">Update</button>
</form>
</body>
</html>