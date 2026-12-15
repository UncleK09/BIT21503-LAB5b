<?php
require "db.php";

$result = $conn->query(
    "SELECT matric, name, programme FROM students ORDER BY matric"
);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Students</title>
</head>
<body>
    <h1>Students</h1>
    <p><a href="add.php">Add a student</a></p>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>Matric</th>
                <th>Name</th>
                <th>Programme</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($student = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($student["matric"]) ?></td>
                    <td><?= htmlspecialchars($student["name"]) ?></td>
                    <td><?= htmlspecialchars($student["programme"]) ?></td>
                    <td>
                        <a href="edit.php?matric=<?= urlencode($student["matric"]) ?>">
                            Edit
                        </a>

                        <form method="post" action="delete.php" style="display:inline"
                              onsubmit="return confirm('Delete this student?')">
                            <input type="hidden" name="matric"
                                   value="<?= htmlspecialchars($student["matric"]) ?>">
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <?php if ($result->num_rows === 0): ?>
        <p>No students found. Add one to begin.</p>
    <?php endif; ?>
</body>
</html>