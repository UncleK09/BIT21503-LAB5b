<?php
require "db.php";

$error = "";
$matric = "";
$name = "";
$programme = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $matric = trim($_POST["matric"] ?? "");
    $name = trim($_POST["name"] ?? "");
    $programme = trim($_POST["programme"] ?? "");

    if ($matric === "" || $name === "" || $programme === "") {
        $error = "Please fill in all fields.";
    } elseif (strlen($matric) > 10 || strlen($name) > 100 || strlen($programme) > 30) {
        $error = "Matric must be at most 10 characters, name 100, and programme 30.";
    } else {
        try {
            $stmt = $conn->prepare(
                "INSERT INTO students (matric, name, programme) VALUES (?, ?, ?)"
            );
            $stmt->bind_param("sss", $matric, $name, $programme);
            $stmt->execute();
            $stmt->close();

            header("Location: index.php");
            exit;
        } catch (mysqli_sql_exception $e) {
            $error = ($e->getCode() === 1062)
                ? "That matric number already exists."
                : "Could not add the student. Check the students table structure.";
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Add student</title>
</head>
<body>
    <h1>Add student</h1>

    <?php if ($error !== ""): ?>
        <p style="color:red"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post">
        <p>
            Matric:
            <input name="matric" maxlength="10" required
                   value="<?= htmlspecialchars($matric) ?>">
        </p>
        <p>
            Name:
            <input name="name" maxlength="100" required
                   value="<?= htmlspecialchars($name) ?>">
        </p>
        <p>
            Programme:
            <input name="programme" maxlength="30" required
                   value="<?= htmlspecialchars($programme) ?>">
        </p>
        <button type="submit">Add student</button>
    </form>

    <p><a href="index.php">Back to student list</a></p>
</body>
</html>