<?php
require 'db.php';

$search = $_GET['search'] ?? '';

if (!empty($search)) {
    $stmt = $pdo->prepare("
        SELECT * FROM students
        WHERE name LIKE :search
        OR email LIKE :search
        OR course LIKE :search
        ORDER BY id DESC
    ");

    $stmt->execute([
        'search' => "%$search%"
    ]);
} else {
    $stmt = $pdo->query("
        SELECT * FROM students
        ORDER BY id DESC
    ");
}

$students = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <script>
        function confirmDelete(id) {
            if (confirm("Are you sure you want to delete this student?")) {
                window.location.href = "delete.php?id=" + id;
            }
        }
    </script>
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h2 class="mb-0">Student Management System</h2>
        </div>

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <a href="add.php" class="btn btn-success">
                    + Add Student
                </a>

                <form method="GET" class="d-flex">
                    <input
                        type="text"
                        name="search"
                        class="form-control me-2"
                        placeholder="Search student..."
                        value="<?= htmlspecialchars($search) ?>"
                    >

                    <button class="btn btn-primary" type="submit">
                        Search
                    </button>

                    <?php if (!empty($search)): ?>
                        <a href="index.php" class="btn btn-secondary ms-2">
                            Reset
                        </a>
                    <?php endif; ?>
                </form>

            </div>

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th width="80">ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Course</th>
                            <th width="180">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if(count($students) > 0): ?>

                        <?php foreach ($students as $s): ?>

                            <tr>

                                <td><?= $s['id']; ?></td>

                                <td>
                                    <?= htmlspecialchars($s['name']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($s['email']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($s['course']); ?>
                                </td>

                                <td>

                                    <a
                                        href="edit.php?id=<?= $s['id']; ?>"
                                        class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <button
                                        type="button"
                                        class="btn btn-danger btn-sm"
                                        onclick="confirmDelete(<?= $s['id']; ?>)">
                                        Delete
                                    </button>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                No students found.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

</body>
</html>