<?php
include 'config.php';
$result = $conn->query("SELECT * FROM students");
?>
<!DOCTYPE html>
<html>
<head><title>CRUD Exam - Read</title></head>
<body>
<h2>Student List</h2>
<a href="create.php">Add New Student</a>
<table border="1" cellpadding="10">
<tr>
    <th>ID</th><th>Full Name</th><th>Email</th><th>Course</th><th>Actions</th>
</tr>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['fullname'] ?></td>
    <td><?= $row['email'] ?></td>
    <td><?= $row['course'] ?></td>
    <td>
        <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
        <a href="delete.php?id=<?= $row['id'] ?>">Delete</a>
    </td>
</tr>
<?php endwhile; ?>
</table>
</body>
</html>