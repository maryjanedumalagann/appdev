<?php
require 'db.php';

$stmt = $pdo->query("SELECT * FROM students");
$students = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<h2>Student Records</h2>

<a href="create.php" class="btn add">+ Add Student</a>

<input type="text" id="search" placeholder="Search students...">

<table id="studentTable">
    <tr>
        <th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Actions</th>
    </tr>

    <?php foreach ($students as $s): ?>
    <tr>
        <td><?= $s['id'] ?></td>
        <td><?= htmlspecialchars($s['name']) ?></td>
        <td><?= htmlspecialchars($s['email']) ?></td>
        <td><?= htmlspecialchars($s['course']) ?></td>
        <td>
            <a class="edit" href="edit.php?id=<?= $s['id'] ?>">Edit</a>
            <a class="delete" href="delete.php?id=<?= $s['id'] ?>"
               onclick="return confirm('Delete this student?')">
               Delete
            </a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<script>
document.getElementById("search").addEventListener("keyup", function() {
    let value = this.value.toLowerCase();
    let rows = document.querySelectorAll("#studentTable tr");

    rows.forEach((row, index) => {
        if(index === 0) return;
        row.style.display = row.innerText.toLowerCase().includes(value) ? "" : "none";
    });
});
</script>

</body>
</html>
